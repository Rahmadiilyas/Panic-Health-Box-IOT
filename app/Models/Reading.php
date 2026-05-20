<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reading extends Model
{
protected $fillable = [
    'device_id',
    'heart_rate',
   
    'temperature',
    'air_quality',
    'status',
];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function alert()
    {
        return $this->hasOne(Alert::class);
    }
}