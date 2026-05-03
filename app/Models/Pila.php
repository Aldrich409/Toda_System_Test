<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pila extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Tell the Pila it belongs to a Driver
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}