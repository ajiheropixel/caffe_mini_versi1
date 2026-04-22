<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $menus = [
            ['nama' => 'Espresso', 'kategori' => 'Kopi', 'harga' => 18000],
            ['nama' => 'Cappuccino', 'kategori' => 'Kopi', 'harga' => 25000],
            ['nama' => 'Latte', 'kategori' => 'Kopi', 'harga' => 27000],
            ['nama' => 'Americano', 'kategori' => 'Kopi', 'harga' => 20000],
            ['nama' => 'Matcha Latte', 'kategori' => 'Non Kopi', 'harga' => 22000],
            ['nama' => 'Chocolate', 'kategori' => 'Non Kopi', 'harga' => 20000],
            ['nama' => 'Croissant', 'kategori' => 'Makanan', 'harga' => 15000],
            ['nama' => 'Cheesecake', 'kategori' => 'Makanan', 'harga' => 28000],
            ['nama' => 'French Fries', 'kategori' => 'Makanan', 'harga' => 18000],
        ];
        
        foreach($menus as $menu) {
            Menu::create($menu);
        }
    }
}