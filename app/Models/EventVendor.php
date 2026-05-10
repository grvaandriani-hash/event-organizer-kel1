<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventVendor extends Model
{
    protected $fillable = [
        'event_id',
        'vendor_id',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}