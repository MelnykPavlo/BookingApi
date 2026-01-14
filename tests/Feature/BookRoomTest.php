<?php

namespace Tests\Feature;

use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookRoomTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_can_be_booked(): void
    {
        $room = Room::factory()->create();
        $response = $this->postJson('/api/book', [
            'room_id' => $room->id,
            'user_id' => 1,
            'start_time' => '2025-01-14 14:00:00',
            'end_time' => '2025-01-14 15:00:00',
        ]);
        $response
            ->assertStatus(201)
            ->assertJsonFragment([
                'room_id' => $room->id,
                'user_id' => 1,
            ]);
        $this->assertDatabaseHas('bookings', [
            'room_id' => $room->id,
            'user_id' => 1,
        ]);
    }

    public function test_room_cannot_be_booked_for_conflict_time(): void
    {
        $room = Room::factory()->create();
        $this->postJson('/api/book', [
            'room_id' => $room->id,
            'user_id' => 1,
            'start_time' => '2025-01-14 14:00:00',
            'end_time' => '2025-01-14 15:00:00',
        ])->assertStatus(201);
        $response = $this->postJson('/api/book', [
            'room_id' => $room->id,
            'user_id' => 2,
            'start_time' => '2025-01-14 14:30:00',
            'end_time' => '2025-01-14 15:30:00',
        ]);
        $response
            ->assertStatus(409)
            ->assertJson([
                'error' => 'ROOM_ALREADY_BOOKED',
            ]);
    }

    public function test_validation_error_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/book', []);
        $response
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'room_id',
                    'user_id',
                    'start_time',
                    'end_time',
                ],
            ]);
    }
}
