<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Booking::query()->with(['resource', 'user'])->orderByDesc('start_at');

        if ($user->role === 'client') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', (int) $request->input('status'));
        }

        if ($request->filled('resource_id')) {
            $query->where('resource_id', (int) $request->input('resource_id'));
        }

        return response()->json(
            $query->paginate((int) $request->input('per_page', 10))
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'resource_id' => ['required', 'integer', 'exists:resources,id'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
        ]);

        $resource = Resource::find($data['resource_id']);

        if (!$resource->is_active) {
            throw ValidationException::withMessages([
                'resource_id' => ['Ресурс недоступен для бронирования.'],
            ]);
        }

        $overlapCount = Booking::query()
            ->where('resource_id', $resource->id)
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
            ->where('start_at', '<', $data['end_at'])
            ->where('end_at', '>', $data['start_at'])
            ->count();

        if ($overlapCount >= $resource->capacity) {
            Log::warning('Booking rejected because slot is full', [
                'user_id' => $request->user()->id,
                'resource_id' => $resource->id,
                'start_at' => $data['start_at'],
                'end_at' => $data['end_at'],
            ]);

            throw ValidationException::withMessages([
                'time' => ['Этот слот уже занят. Выберите другое время.'],
            ]);
        }

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'resource_id' => $resource->id,
            'start_at' => $data['start_at'],
            'end_at' => $data['end_at'],
            'status' => Booking::STATUS_PENDING,
        ]);

        Log::info('Booking created', [
            'booking_id' => $booking->id,
            'user_id' => $booking->user_id,
        ]);

        return response()->json($booking->load(['resource', 'user']), 201);
    }

    public function update(Request $request, Booking $booking)
    {
        abort_if($request->user()->role === 'client', 403, 'Forbidden');

        $data = $request->validate([
            'status' => ['required', 'integer', 'in:0,1,2,3'],
        ]);

        $newStatus = (int) $data['status'];
        $currentStatus = (int) $booking->status;

        $allowedTransitions = [
            Booking::STATUS_PENDING => [Booking::STATUS_CONFIRMED, Booking::STATUS_CANCELLED],
            Booking::STATUS_CONFIRMED => [Booking::STATUS_COMPLETED, Booking::STATUS_CANCELLED],
            Booking::STATUS_CANCELLED => [],
            Booking::STATUS_COMPLETED => [],
        ];

        if (!in_array($newStatus, $allowedTransitions[$currentStatus], true) && $newStatus !== $currentStatus) {
            return response()->json([
                'message' => 'Недопустимый переход статуса'
            ], 422);
        }

        $booking->update(['status' => $newStatus]);

        Log::info('Booking status changed', [
            'booking_id' => $booking->id,
            'old_status' => $currentStatus,
            'new_status' => $newStatus,
            'changed_by' => $request->user()->id,
        ]);

        return response()->json($booking->load(['resource', 'user']));
    }

    public function cancel(Request $request, Booking $booking)
    {
        $user = $request->user();

        if ($user->role === 'client' && (int) $booking->user_id !== (int) $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ((int) $booking->status === Booking::STATUS_CANCELLED) {
            return response()->json(['message' => 'Booking already cancelled'], 422);
        }

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_by' => $user->id,
            'cancel_reason' => $data['reason'] ?? null,
        ]);

        Log::info('Booking cancelled', [
            'booking_id' => $booking->id,
            'cancelled_by' => $user->id,
            'reason' => $data['reason'] ?? null,
        ]);

        return response()->json($booking->load(['resource', 'user']));
    }
}