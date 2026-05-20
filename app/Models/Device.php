<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = ['nama_device', 'kode_device'];

    public function readings()
    {
        return $this->hasMany(Reading::class);
    }
}