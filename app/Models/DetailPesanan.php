<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    use HasFactory;
    protected $fillable = ['kode_pesanan', 'menu_id', 'jumlah', 'subtotal'];
    
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
    
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'kode_pesanan', 'kode_pesanan');
    }
}