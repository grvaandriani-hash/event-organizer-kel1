<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'klien_id',
        'nama_event',
        'tanggal_event',
        'lokasi',
    ];
}