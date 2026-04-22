<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;
    protected $fillable = ['kode_pesanan', 'tipe', 'meja', 'total', 'status'];
    
    public function details()
    {
        return $this->hasMany(DetailPesanan::class, 'kode_pesanan', 'kode_pesanan');
    }
    
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'kode_pesanan', 'kode_pesanan');
    }
}