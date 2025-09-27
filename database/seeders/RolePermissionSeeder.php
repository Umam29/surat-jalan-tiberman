<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'create delivery order',
            'edit delivery order',
            'view delivery order',
            'scan delivery order',
            'upload proofs',
            'manage users',
            'manage groups',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Roles
        $creator = Role::firstOrCreate(['name' => 'creator']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $viewer = Role::firstOrCreate(['name' => 'view-only']);
        $super = Role::firstOrCreate(['name' => 'superuser']);

        // Assign Permissions to Roles
        $creator->givePermissionTo(['create delivery order', 'edit delivery order', 'upload proofs', 'view delivery order']);
        $admin->givePermissionTo(['scan delivery order', 'upload proofs', 'view delivery order']);
        $viewer->givePermissionTo(['view delivery order']);
        $super->givePermissionTo(Permission::all());

        Departement::truncate();
        User::truncate();

        if (!Departement::where('slug', 'superadmin')->exists()) {
            Departement::create(['name' => 'superadmin', 'slug' => Str::slug('superadmin')]);
        }

        if (!User::where('email', 'super@local')->exists()) {
            $u = User::create(['name' => 'Super User', 'email' => 'super@local', 'password' => Hash::make('password'), 'departement_id' => 1]);
        } else {
            $u = User::where('email', 'super@local')->first();
        }

        $u->assignRole('superuser');
    }
}
