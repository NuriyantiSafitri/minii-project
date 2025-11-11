<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{

    public function user()
{
    return $this->belongsTo(User::class);
}

    use HasFactory;

    protected $table = 'produks'; // pastikan nama tabel sesuai di database

    protected $fillable = [
        'nama',
        'harga',
        'stok',
    ];
}
