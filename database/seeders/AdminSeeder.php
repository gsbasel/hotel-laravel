<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Mencegah duplikasi role jika seeder dijalankan berkali-kali
        $role = Role::firstOrCreate(['name' => 'admin']);

        // Mencegah duplikasi user admin
        $user = User::firstOrCreate([
            'email' => 'admin@hotel.com',
        ], [
            'name' => 'Admin Hotel',
            'password' => Hash::make('password'), // Passwordnya: password
        ]);

        // Assign role 'admin' ke user tersebut
        // Metode syncRoles akan menghapus role lama dan menambahkan role baru
        $user->syncRoles($role);
    }
}