<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Role;
use Illuminate\Console\Command;

class AssignUserRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:assign-role {email} {role}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign a role to a user by email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $roleName = $this->argument('role');

        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User with email {$email} not found!");
            return 1;
        }

        $role = Role::where('role_name', $roleName)->first();
        
        if (!$role) {
            $this->error("Role {$roleName} not found!");
            $this->info("Available roles:");
            Role::all()->each(function($r) {
                $this->line("  - {$r->role_name}");
            });
            return 1;
        }

        // Remove existing roles and assign new one
        $user->roles()->sync([$role->id]);

        $this->info("Successfully assigned role '{$roleName}' to user '{$user->email}'");
        
        // Show user's permissions
        $permissions = $user->getAllPermissions();
        $this->info("\nUser now has {$permissions->count()} permissions:");
        $permissions->take(10)->each(function($p) {
            $this->line("  - {$p->permission_name}");
        });
        
        if ($permissions->count() > 10) {
            $this->line("  ... and " . ($permissions->count() - 10) . " more");
        }

        return 0;
    }
}
