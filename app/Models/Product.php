<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Tambahkan ini: Daftar kolom yang boleh diisi user
    protected $fillable = [
        'nama_barang',
        'stok',
        'harga',
        'kategori',
    ];
}