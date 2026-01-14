<?php

namespace App\Http\Controllers;

use App\Exceptions\RoomAlreadyBookedException;
use App\Http\Requests\BookRoomRequest;
use App\Services\BookingService;
use Illuminate\Http\JsonResponse;

class BookingController extends Controller
{
    public function __construct(private BookingService $bookingService)
    {
    }

    public function store(BookRoomRequest $request): JsonResponse
    {
        try {
            $booking = $this->bookingService->book($request->validated());
            return response()->json($booking, 201);
        } catch (RoomAlreadyBookedException $e) {
            return response()->json([
                'error' => 'ROOM_ALREADY_BOOKED',
                'message' => $e->getMessage(),
            ], 409);
        }
    }
}
