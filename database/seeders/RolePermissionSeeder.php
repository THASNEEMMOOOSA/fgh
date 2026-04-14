<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        app('Spatie\Permission\PermissionRegistrar')->forgetCachedPermissions(); 
        
        $permissions=[
            'create posts',
            'edit own posts',
            'edit all posts',
            'delete own posts',
            'delete all posts',
            'publish posts',
            'manage users',
            'manage roles',
        ];

        foreach($permissions as $permission){
            Permission::create(['name' => $permission]);
        }

        $adminRole = \Spatie\Permission\Models\Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $editorRole = \Spatie\Permission\Models\Role::create(['name' => 'editor']);
        $editorRole->givePermissionTo([
            'create posts',
            'edit all posts',
            'delete all posts',
            'publish posts',
        ]);

        $authorRole = \Spatie\Permission\Models\Role::create(['name' => 'author']);
        $authorRole->givePermissionTo([
            'create posts',
            'edit own posts',
            'delete own posts',
        ]);
        $subscriberRole = \Spatie\Permission\Models\Role::create(['name' => 'subscriber']);
        $subscriberRole->givePermissionTo([
            
        ]);
    }
}
