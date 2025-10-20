<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Megye extends Model
{
    protected $fillable = ['nev'];

    public $timestamps = false;

    public function iranyitoszamok(): HasMany
    {
        return $this->hasMany(Iranyitoszam::class);
    }
}
