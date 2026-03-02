<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * manager/teacher: все отзывы
     * client: только свои
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Review::query()->with(['booking.resource', 'user']);

        if ($user->role === 'client') {
            $query->where('user_id', $user->id);
        }

        return response()->json(
            $query->orderByDesc('id')->get()
        );
    }

    /**
     * client: создать отзыв к своей confirmed/completed брони
     * 1 отзыв на 1 booking (unique index)
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'client') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'rating'     => ['required', 'integer', 'min:1', 'max:5'],
            'comment'    => ['nullable', 'string', 'max:2000'],
        ]);

        $booking = Booking::query()->whereKey($data['booking_id'])->firstOrFail();

        if ((int)$booking->user_id !== (int)$user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if (!in_array($booking->status, [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED], true)) {
            return response()->json([
                'message' => 'Review allowed only for confirmed/completed bookings'
            ], 422);
        }

        if (Review::query()->where('booking_id', $booking->id)->exists()) {
            return response()->json([
                'message' => 'Review already exists for this booking'
            ], 422);
        }

        $review = Review::create([
            'booking_id'  => $booking->id,
            'resource_id' => $booking->resource_id, 
            'user_id'     => $user->id,
            'rating'      => $data['rating'],
            'comment'     => $data['comment'] ?? null,
        ]);

        return response()->json(
            $review->load(['booking.resource', 'user']),
            201
        );
    }
}
