<?php

namespace App\Exceptions;

use DomainException;

class RoomAlreadyBookedException extends DomainException
{
    protected $message = 'Room is already booked for this time range';
}
