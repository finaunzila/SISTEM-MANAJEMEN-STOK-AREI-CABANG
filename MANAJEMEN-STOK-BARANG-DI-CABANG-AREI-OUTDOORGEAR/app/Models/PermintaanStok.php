<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermintaanStok extends Model
{
    use HasFactory;

    protected $table = 'permintaan_stok';

    // 🔥 PK custom
    protected $primaryKey = 'id_permintaan_stok';

    protected $fillable = [
        'id_user',
        'cabang',
        'tanggal_permintaan',
        'status',
        'alasan'
    ];

    /**
     * Relasi: permintaan_stok -> detail_permintaan
     */
    public function details()
    {
        return $this->hasMany(
            DetailPermintaan::class,
            'id_permintaan',       // FK di detail_permintaan
            'id_permintaan_stok'   // PK di permintaan_stok
        );
    }

    /**
     * Relasi ke user (admin)
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
