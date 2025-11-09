<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Gate;

class TestUserPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:test-permissions {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test user permissions and role access';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User with email {$email} not found!");
            return 1;
        }

        $this->info("Testing permissions for: {$user->email}");
        $this->info("Username: {$user->username}");
        
        // Show roles
        $this->newLine();
        $this->info("Roles:");
        $user->roles->each(function($role) {
            $this->line("  ✓ {$role->role_name}");
        });

        // Check if Super Admin
        $this->newLine();
        if ($user->isSuperAdmin()) {
            $this->info("⭐ This user is a SUPER ADMIN - Has access to EVERYTHING!");
        }

        // Test some common permissions
        $this->newLine();
        $this->info("Testing Common Permissions:");
        
        $testPermissions = [
            'students.view',
            'teachers.view',
            'classes.view',
            'fees.view',
            'users.view',
            'roles.view',
            'settings.view',
        ];

        foreach ($testPermissions as $permission) {
            $hasPermission = $user->hasPermission($permission);
            $canGate = Gate::forUser($user)->allows($permission);
            
            $status = ($hasPermission || $canGate) ? '✓' : '✗';
            $color = ($hasPermission || $canGate) ? 'info' : 'error';
            
            $this->$color("  {$status} {$permission}");
        }

        // Show all permissions
        $this->newLine();
        $permissions = $user->getAllPermissions();
        $this->info("Total Permissions: {$permissions->count()}");
        
        if ($permissions->count() > 0 && !$user->isSuperAdmin()) {
            $this->info("First 10 permissions:");
            $permissions->take(10)->each(function($p) {
                $this->line("  - {$p->permission_name}");
            });
        }

        return 0;
    }
}
