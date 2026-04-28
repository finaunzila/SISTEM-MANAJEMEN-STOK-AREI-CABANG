<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPermintaan extends Model
{
    use HasFactory;

    protected $table = 'detail_permintaan';

    // 🔥 WAJIB SESUAI DB
    protected $fillable = [
        'id_permintaan',
        'id_produk',
        'qty'
    ];

    /**
     * Relasi ke PermintaanStok
     * detail_permintaan.id_permintaan → permintaan_stok.id_permintaan_stok
     */
    public function permintaan()
    {
        return $this->belongsTo(
            PermintaanStok::class,
            'id_permintaan',
            'id_permintaan_stok'
        );
    }

    /**
     * Relasi ke Produk
     */
    public function produk()
    {
        return $this->belongsTo(
            Produk::class,
            'id_produk',
            'id_produk'
        );
    }
}
