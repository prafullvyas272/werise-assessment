<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class DeleteInactiveUsersRecords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:delete-inactive';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete users who have been inactive for a specific period';

    /**
     * Execute the console command.
     */
    public function handle()
    {
          
        // Get and delete inactive users
        $deletedUsers = User::where('active_status', 0)
        ->where('role_id', '!=', 1)
        ->delete();

        $this->info("Deleted $deletedUsers inactive users.");
    }
}
