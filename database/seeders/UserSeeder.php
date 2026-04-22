<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Hapus dulu agar tidak duplikat
        User::where('email', 'admin@caffemini.com')->delete();
        User::where('email', 'kasir@caffemini.com')->delete();
        
        // Buat Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@caffemini.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);
        
        // Buat Kasir
        User::create([
            'name' => 'Kasir Caffe',
            'email' => 'kasir@caffemini.com',
            'password' => Hash::make('password'),
            'role' => 'kasir'
        ]);
        
        $this->command->info('User Admin dan Kasir berhasil dibuat!');
        $this->command->info('Email: admin@caffemini.com / kasir@caffemini.com');
        $this->command->info('Password: password');
    }
}