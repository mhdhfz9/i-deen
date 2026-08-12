<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\User;
use Illuminate\Console\Command;

class IdeenSeedDemoEventCommand extends Command
{
    protected $signature = 'ideen:seed-demo-event';

    protected $description = 'Tambah satu program contoh jika jadual events masih kosong.';

    public function handle(): int
    {
        if (Event::query()->exists()) {
            $this->info('Jadual events sudah ada rekod. Tiada perubahan.');

            return self::SUCCESS;
        }

        $user = User::query()->orderByDesc('is_admin')->first();
        if ($user === null) {
            $this->error('Tiada pengguna dalam pangkalan data.');

            return self::FAILURE;
        }

        Event::query()->create([
            'user_id' => $user->id,
            'name' => 'Program Contoh i-Deen',
            'event_date' => now()->addMonth()->startOfDay(),
        ]);

        $this->info('Program contoh ditambah untuk pengguna: '.$user->name.' (ID '.$user->id.').');

        return self::SUCCESS;
    }
}
