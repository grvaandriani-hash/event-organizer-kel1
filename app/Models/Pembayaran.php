<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'vendor_id',
        'total_bayar',
        'metode_bayar',
        'status_bayar',
    ];
}