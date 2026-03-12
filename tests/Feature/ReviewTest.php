<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Resource;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_create_review_for_confirmed_booking(): void
    {
        $user = User::factory()->create(['role' => 'client']);

        $resource = Resource::create([
            'title' => 'Индивидуальное занятие',
            'type' => 'training',
            'description' => 'Тест',
            'capacity' => 1,
            'is_active' => true,
            'attributes' => [],
        ]);

        $booking = Booking::create([
            'user_id' => $user->id,
            'resource_id' => $resource->id,
            'start_at' => '2026-03-15T10:00:00Z',
            'end_at' => '2026-03-15T11:00:00Z',
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/reviews', [
                'booking_id' => $booking->id,
                'rating' => 5,
                'comment' => 'Отлично',
            ])
            ->assertCreated()
            ->assertJsonFragment([
                'booking_id' => $booking->id,
                'rating' => 5,
            ]);
    }

    public function test_cannot_create_second_review_for_same_booking(): void
    {
        $user = User::factory()->create(['role' => 'client']);

        $resource = Resource::create([
            'title' => 'Индивидуальное занятие',
            'type' => 'training',
            'description' => 'Тест',
            'capacity' => 1,
            'is_active' => true,
            'attributes' => [],
        ]);

        $booking = Booking::create([
            'user_id' => $user->id,
            'resource_id' => $resource->id,
            'start_at' => '2026-03-15T10:00:00Z',
            'end_at' => '2026-03-15T11:00:00Z',
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'resource_id' => $resource->id,
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => 'Первый отзыв',
        ]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/reviews', [
                'booking_id' => $booking->id,
                'rating' => 4,
                'comment' => 'Второй отзыв',
            ])
            ->assertStatus(422);
    }
}