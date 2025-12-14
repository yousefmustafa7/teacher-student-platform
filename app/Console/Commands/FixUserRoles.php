<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fix-user-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix users without a role by setting them to student';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $usersWithoutRole = User::whereNull('role')->orWhere('role', '')->get();
        
        if ($usersWithoutRole->isEmpty()) {
            $this->info('No users without a role found.');
            return;
        }
        
        $count = 0;
        foreach ($usersWithoutRole as $user) {
            $user->role = 'student';
            $user->save();
            $count++;
        }
        
        $this->info("Fixed {$count} users by setting their role to 'student'.");
    }
}
