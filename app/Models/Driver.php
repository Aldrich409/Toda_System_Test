<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Driver extends Model
{
   protected $guarded = []; 

    public function toda()
    {
       return $this->belongsTo(Toda::class);
    }

    public function tricycles()
    {
        return $this->hasMany(Tricycle::class);
    }

  
    protected static function booted()
    {
       static::creating(function ($driver) {
            if (empty($driver->qr_code_hash)) {
                $driver->qr_code_hash = 'ANGONO-' . strtoupper(Str::random(8));
            }
        });
    }
}
