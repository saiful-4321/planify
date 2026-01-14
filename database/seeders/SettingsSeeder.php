<?php

namespace Database\Seeders;

use App\Modules\UserManagement\Models\Module;
use Illuminate\Database\Seeder;
use App\Modules\UserManagement\Models\Permission;
use App\Modules\UserManagement\Models\Role;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Settings Module
        $module = Module::firstOrCreate(['name' => 'Settings'], ['status' => 1]);

        $permissions = [
            'settings-list',
            'company-settings-update',
            'theme-settings-update',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'module_id' => $module->id
            ]);
        }

        // Assign permissions to Super Admin (implicitly done via Gate in AppServiceProvider, but let's assign to Admin too if needed, or just ensure they exist)
        // The AppServiceProvider grants Super Admin all permissions.
        // Let's assign to Admin role as well for now, or just leave it as created.
        // The previous seeder assigned to Admin. Let's do that.

        $adminRole = Role::where('name', 'Admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo($permissions);
        }

        // Create Default Company Settings
        \App\Modules\Settings\Models\CompanySetting::firstOrCreate([], [
            'company_name' => 'Sylnovia',
            'short_name' => 'SYL',
            'contact_person' => 'Admin User',
            'address' => '123 Tech Street',
            'city' => 'Silicon Valley',
            'state' => 'CA',
            'zip_code' => '94000',
            'country' => 'USA',
            'email' => 'admin@sylnovia.com',
            'phone' => '+1-555-0123',
            'website_url' => 'https://sylnovia.com',
            'meta_title' => 'Sylnovia - Premium Solutions',
            'meta_desc' => 'Leading provider of tech solutions.',
            'meta_tags' => 'tech, software, solutions',
            'registration_active' => true,
            'password_reset_active' => true,
            'date_format' => 'Y-m-d',
            'time_format' => 'H:i:s',
            'timezone' => 'UTC',
            'currency_symbol' => '$',
            'currency_code' => 'USD',
        ]);
    }
}
