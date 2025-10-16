<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class SetupPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:setup-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup permissions and roles for the application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Setting up permissions and roles...');

        // Create permissions
        $permissions = [
            'view patients',
            'create patients',
            'edit patients',
            'delete patients',
            'view sessions',
            'create sessions',
            'edit sessions',
            'delete sessions',
            'view services',
            'create services',
            'edit services',
            'delete services',
            'view packages',
            'create packages',
            'edit packages',
            'delete packages',
            'manage users',
            'view reports',
            'view transactions',
            'create transactions',
            'edit transactions',
            'delete transactions',
            'view referral doctors',
            'create referral doctors',
            'edit referral doctors',
            'delete referral doctors',
            'manage settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
            $this->info("Permission '{$permission}' created/updated.");
        }

        // Create admin role and assign all permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions(Permission::all());
        $this->info('Admin role created and permissions assigned.');

        // Assign admin role to first user if exists
        $user = User::first();
        if ($user) {
            $user->assignRole('admin');
            $this->info("Admin role assigned to user: {$user->name}");
        } else {
            $this->warn('No users found to assign admin role.');
        }

        $this->info('Permissions and roles setup completed successfully!');
    }
}
