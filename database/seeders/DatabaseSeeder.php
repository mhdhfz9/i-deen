<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::factory()->create([
            'name' => 'Test User',
            'ic_number' => '900101015555',
            'email' => 'test@example.com',
            'is_admin' => true,
            'approved_at' => now(),
        ]);

        if (Event::query()->doesntExist()) {
            Event::query()->create([
                'user_id' => $user->id,
                'name' => 'Program Contoh i-Deen',
                'event_date' => now()->addMonth()->startOfDay(),
            ]);
        }
    }
}
