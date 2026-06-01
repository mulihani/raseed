<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CoreSystemSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'manage warehouses',
            'manage ink items',
            'manage departments',
            'manage users',
            'manage roles',
            'stock supply',
            'stock issue',
            'view reports',
            'view audit logs',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $superAdmin = Role::findOrCreate('Super Admin')->syncPermissions($permissions);
        Role::findOrCreate('Warehouse Employee')->syncPermissions(['stock supply', 'stock issue', 'view reports']);
        Role::findOrCreate('Report Viewer')->syncPermissions(['view reports']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Super Admin', 'password' => Hash::make('password')]
        );
        $admin->assignRole($superAdmin);

        Warehouse::firstOrCreate(
            ['name_en' => 'Main Warehouse'],
            ['name_ar' => 'المستودع الرئيسي', 'location' => 'HQ']
        );

        Department::firstOrCreate(
            ['name_en' => 'Production'],
            ['name_ar' => 'الإنتاج', 'printer_model' => null]
        );

        Department::firstOrCreate(
            ['name_en' => 'Maintenance'],
            ['name_ar' => 'الصيانة', 'printer_model' => null]
        );
    }
}
