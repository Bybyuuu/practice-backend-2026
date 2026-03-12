<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Review::query()->with(['booking.resource', 'user', 'resource']);

        if ($user->role === 'client') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('resource_id')) {
            $query->where('resource_id', (int) $request->input('resource_id'));
        }

        return response()->json(
            $query->orderByDesc('id')->paginate((int) $request->input('per_page', 10))
        );
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'client') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking = Booking::query()->whereKey($data['booking_id'])->firstOrFail();

        if ((int) $booking->user_id !== (int) $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if (!in_array((int) $booking->status, [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED], true)) {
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
            'booking_id' => $booking->id,
            'resource_id' => $booking->resource_id,
            'user_id' => $user->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        Log::info('Review created', [
            'review_id' => $review->id,
            'booking_id' => $booking->id,
            'user_id' => $user->id,
        ]);

        return response()->json(
            $review->load(['booking.resource', 'user', 'resource']),
            201
        );
    }
}