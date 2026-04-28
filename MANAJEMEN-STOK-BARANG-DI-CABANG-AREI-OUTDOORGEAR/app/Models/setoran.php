<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setoran extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'invoice_number',
        'total_tagihan',
        'total_bayar',
        'sisa_hutang',
        'status_pembayaran',
        'snap_token',
    ];
}