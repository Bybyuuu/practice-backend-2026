<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_booking(): void
    {
        $resource = Resource::create([
            'title' => 'Индивидуальное занятие',
            'type' => 'training',
            'description' => 'Тест',
            'capacity' => 1,
            'is_active' => true,
            'attributes' => [],
        ]);

        $this->postJson('/api/bookings', [
            'resource_id' => $resource->id,
            'start_at' => '2026-03-15T10:00:00Z',
            'end_at' => '2026-03-15T11:00:00Z',
        ])->assertUnauthorized();
    }

    public function test_client_can_create_booking(): void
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

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/bookings', [
                'resource_id' => $resource->id,
                'start_at' => '2026-03-15T10:00:00Z',
                'end_at' => '2026-03-15T11:00:00Z',
            ])
            ->assertCreated()
            ->assertJsonFragment([
                'resource_id' => $resource->id,
            ]);
    }

    public function test_client_cannot_change_booking_status(): void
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
            'status' => Booking::STATUS_PENDING,
        ]);

        $this->actingAs($user, 'sanctum')
            ->patchJson("/api/bookings/{$booking->id}", [
                'status' => Booking::STATUS_CONFIRMED,
            ])
            ->assertForbidden();
    }
}