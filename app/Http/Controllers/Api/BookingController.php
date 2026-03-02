<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Booking::query()->with(['resource','user'])->orderByDesc('start_at');

        // клиент видит только свои брони
        if ($user->role === 'client') {
            $query->where('user_id', $user->id);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'resource_id' => ['required','integer','exists:resources,id'],
            'start_at'    => ['required','date'],
            'end_at'      => ['required','date','after:start_at'],
        ]);

        $resource = Resource::findOrFail($data['resource_id']);

        // по ТЗ/логике — нельзя бронировать неактивный ресурс
        if (!$resource->is_active) {
            throw ValidationException::withMessages([
                'resource_id' => ['Ресурс недоступен для бронирования.'],
            ]);
        }

        $activeStatuses = ['pending', 'confirmed'];

        $overlapCount = Booking::query()
            ->where('resource_id', $resource->id)
            ->whereIn('status', $activeStatuses)
            ->where('start_at', '<', $data['end_at'])
            ->where('end_at',   '>', $data['start_at'])
            ->count();

        if ($overlapCount >= $resource->capacity) {
            throw ValidationException::withMessages([
                'time' => ['Этот слот уже занят. Выберите другое время.'],
            ]);
        }

        $booking = Booking::create([
            'user_id'     => $request->user()->id,
            'resource_id' => $resource->id,
            'start_at'    => $data['start_at'],
            'end_at'      => $data['end_at'],
            'status'      => 'pending',
        ]);

        return response()->json($booking->load(['resource','user']), 201);
    }

    public function update(Request $request, Booking $booking)
    {
        // клиенту запрещаем менять статус (у тебя уже 403 — оставляем)
        abort_if($request->user()->role === 'client', 403, 'Forbidden');

        $data = $request->validate([
            'status' => ['required','in:pending,confirmed,cancelled,completed'],
        ]);

        $booking->update(['status' => $data['status']]);

        return response()->json($booking->load(['resource','user']));
    }

    public function cancel(Request $request, Booking $booking)
    {
        $user = $request->user();

        // клиент может отменить только свою бронь
        if ($user->role === 'client' && $booking->user_id !== $user->id) {
            abort(403, 'Forbidden');
        }

        $data = $request->validate([
            'reason' => ['nullable','string','max:500'],
        ]);

        $booking->update([
            'status'        => 'cancelled',
            'cancelled_by'  => $user->id,
            'cancel_reason' => $data['reason'] ?? null,
        ]);

        return response()->json($booking->load(['resource','user']));
    }
}