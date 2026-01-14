<?php

namespace App\Repositories;

use App\Models\Booking;
use Carbon\CarbonImmutable;

class BookingRepository
{
    public function hasConflict(int $roomId, CarbonImmutable $start, CarbonImmutable $end): bool
    {
        return Booking::where('room_id', $roomId)
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->lockForUpdate()
            ->exists();
    }

    public function create(array $data): Booking
    {
        return Booking::create($data);
    }
}
