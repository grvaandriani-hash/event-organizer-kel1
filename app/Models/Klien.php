<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Klien extends Model
{
protected $fillable = [
    'nama_klien',
    'no_hp',
    'email',
    'alamat',
];
}
