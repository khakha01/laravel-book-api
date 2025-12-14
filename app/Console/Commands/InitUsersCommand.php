<?php

namespace App\Console\Commands;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Models\User;
use Illuminate\Console\Command;

class InitUsersCommand extends Command
{

    protected $signature = 'app:init-users-command';

    protected $description = 'Init user';

    public function handle()
    {
        $user = User::make('Admin', 'khakha5087@gmail.com','123456');
        app(IUserRepository::class)->save($user);
        return static::SUCCESS;
    }
}
