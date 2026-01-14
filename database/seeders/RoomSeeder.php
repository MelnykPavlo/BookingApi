<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            ['name' => 'Room A'],
            ['name' => 'Room B'],
            ['name' => 'Room C']
        ];
        Room::upsert($rooms, ['name'], []);
    }
}
