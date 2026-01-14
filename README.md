# Simple Booking API

A REST API for booking meeting rooms in an office environment.

Built with **Laravel** and **MySQL**.

---

## Installation

1. Clone the repository:

```bash
git clone <repo_url>
cd booking_api
```

2. Install dependencies:

```bash
composer install
```

3. Copy environment file:

```bash
cp .env.example .env
```

4. Configure your database connection in .env:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=booking_api
DB_USERNAME=root
DB_PASSWORD=
```

5. Generate the application key:

```bash
php artisan key:generate
```

6. Run migrations and seed initial data:

```bash
php artisan migrate --seed
```
    RoomSeeder creates 3 test meeting rooms.

## Architecture

- Controller: just gets the request and calls the service

- Service: handles all the booking logic, checks for overlapping bookings, and manages transactions

- Repository: talks directly to the database

- Models: Booking stores dates using CarbonImmutable

- Seeder: RoomSeeder adds rooms and can be run multiple times without breaking anything

How we prevent double bookings: we use lockForUpdate in a transaction so that two bookings can’t happen at the same time

## Api

### POST /api/book

Description: Create a booking for a meeting room.

Request Body (JSON):

```json
{
    "room_id": 1,
    "user_id": 5,
    "start_time": "2025-01-14 14:00:00",
    "end_time": "2025-01-14 15:00:00"
}
```

Validation Rules:

  - room_id: required, must exist in rooms table

  - user_id: required

  - start_time: required, valid date

  - end_time: required, valid date, after start_time

Responses:

| Situation          | HTTP | Response Example                                                                                  |
|-------------------|------|--------------------------------------------------------------------------------------------------|
| Booking successful | 201  | `{ "room_id": 1, "user_id": 5, "start_time": "2025-01-14 14:00:00", "end_time": "2025-01-14 15:00:00" }` |
| Booking conflict   | 409  | `{ "error": "ROOM_ALREADY_BOOKED", "message": "Room is already booked for this time range" }`    |
| Validation error   | 422  | `{ "message": "Validation failed", "errors": { "room_id": ["The room id field is required."] } }` |

### Testing

Run tests:
```bash
php artisan test
```
