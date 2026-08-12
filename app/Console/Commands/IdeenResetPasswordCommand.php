<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class IdeenResetPasswordCommand extends Command
{
    protected $signature = 'ideen:reset-password {ic_number : No. IC 12 digit} {password : Kata laluan baharu}';

    protected $description = 'Tetapkan semula kata laluan pengguna mengikut No. IC (pemulihan / pembangunan).';

    public function handle(): int
    {
        $ic = $this->argument('ic_number');
        if (! preg_match('/^\d{12}$/', $ic)) {
            $this->error('No. IC mesti 12 digit.');

            return self::FAILURE;
        }

        $user = User::query()->where('ic_number', $ic)->first();
        if ($user === null) {
            $this->error('Tiada pengguna dengan No. IC tersebut. Akaun lama tanpa No. IC tidak boleh log masuk melalui borang IC sahaja.');

            return self::FAILURE;
        }

        $user->forceFill([
            'password' => Hash::make($this->argument('password')),
        ])->save();

        $this->info('Kata laluan dikemas kini untuk: '.$user->name.' ('.$ic.').');

        return self::SUCCESS;
    }
}
