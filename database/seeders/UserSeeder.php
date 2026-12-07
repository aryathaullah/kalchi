<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@kalchi.test'],
            ['name' => 'Admin Kal-Chi', 'password' => Hash::make('kalchi123')]
        );

        // role tidak ada di $fillable, jadi diisi manual di sini (kode yang dipercaya)
        $admin->role = 'admin';
        $admin->save();
    }
}
