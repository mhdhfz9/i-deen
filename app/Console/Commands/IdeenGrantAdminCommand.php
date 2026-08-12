<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class IdeenGrantAdminCommand extends Command
{
    protected $signature = 'ideen:grant-admin {ic_number : No. IC 12 digit}';

    protected $description = 'Jadikan pengguna sebagai pentadbir dan sahkan akaun mereka.';

    public function handle(): int
    {
        $ic = $this->argument('ic_number');
        if (! preg_match('/^\d{12}$/', $ic)) {
            $this->error('No. IC mesti 12 digit.');

            return self::FAILURE;
        }

        $user = User::query()->where('ic_number', $ic)->first();
        if ($user === null) {
            $this->error('Tiada pengguna dengan No. IC tersebut.');

            return self::FAILURE;
        }

        $user->forceFill([
            'is_admin' => true,
            'approved_at' => $user->approved_at ?? now(),
        ])->save();

        $this->info('Pentadbir diberikan kepada: '.$user->name.' ('.$ic.').');

        return self::SUCCESS;
    }
}
