<?php

namespace App\Console\Commands;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Console\Command;

class CheckPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permissions:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check if permissions are seeded in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking Permission System...');
        $this->newLine();

        // Check permissions
        $permissionCount = Permission::count();
        $this->info("Permissions in database: {$permissionCount}");
        
        if ($permissionCount === 0) {
            $this->error('❌ No permissions found!');
            $this->newLine();
            $this->warn('You need to seed permissions first:');
            $this->line('  php artisan db:seed --class=PermissionSeeder');
            $this->newLine();
            return 1;
        } else {
            $this->info("✓ Permissions are seeded");
        }

        // Check roles
        $roleCount = Role::count();
        $this->info("Roles in database: {$roleCount}");
        
        if ($roleCount === 0) {
            $this->warn('⚠ No roles found!');
        } else {
            $this->info("✓ Roles exist");
        }

        // Show permission breakdown
        $this->newLine();
        $this->info('Permission Breakdown:');
        
        $grouped = Permission::all()->groupBy(function($permission) {
            return explode('.', $permission->permission_name)[0];
        });

        foreach ($grouped as $module => $perms) {
            $this->line("  {$module}: {$perms->count()} permissions");
        }

        // Show roles with permission counts
        $this->newLine();
        $this->info('Roles with Permission Counts:');
        
        $roles = Role::withCount('permissions')->get();
        foreach ($roles as $role) {
            $this->line("  {$role->role_name}: {$role->permissions_count} permissions");
        }

        $this->newLine();
        $this->info('✓ Permission system is properly configured!');
        
        return 0;
    }
}
