<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;
use Illuminate\Support\Str;

class TableSeeder extends Seeder
{
    public function run()
    {
        // Pastikan tabel kosong dulu
        Table::truncate();
        
        $tables = [];
        for ($i = 1; $i <= 10; $i++) {
            $tables[] = [
                'nomor_meja' => 'Meja ' . $i,
                'kapasitas' => rand(2, 6),
                'qr_token' => (string) Str::uuid(),
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        Table::insert($tables);
        
        $this->command->info('10 meja berhasil ditambahkan!');
    }
}