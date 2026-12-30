<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       \Artisan::call('cache:clear');
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        Permission::create(['name' => 'User access']);
        Permission::create(['name' => 'User create']);
        Permission::create(['name' => 'User edit']);
        Permission::create(['name' => 'User delete']);
        Permission::create(['name' => 'Role access']);
        Permission::create(['name' => 'Role create']);
        Permission::create(['name' => 'Role edit']);
        Permission::create(['name' => 'Role delete']);
        Permission::create(['name' => 'Permission access']);
        Permission::create(['name' => 'Permission create']);
        Permission::create(['name' => 'Permission edit']);
        Permission::create(['name' => 'Permission delete']);
    }
}
