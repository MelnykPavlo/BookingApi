<?php

namespace App\Services;

use App\Exceptions\RoomAlreadyBookedException;
use App\Models\Booking;
use App\Repositories\BookingRepository;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function __construct(private BookingRepository $bookingRepository)
    {
    }

    public function book(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            $start = CarbonImmutable::parse($data['start_time']);
            $end = CarbonImmutable::parse($data['end_time']);
            if ($this->bookingRepository->hasConflict($data['room_id'], $start, $end)) {
                throw new RoomAlreadyBookedException();
            }
            return $this->bookingRepository->create([
                'room_id' => $data['room_id'],
                'user_id' => $data['user_id'],
                'start_time' => $start,
                'end_time' => $end,
            ]);
        });
    }
}
