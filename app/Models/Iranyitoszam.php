<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Iranyitoszam extends Model
{
    protected $table = 'iranyitoszamok';

    protected $fillable = ['iranyitoszam', 'telepules', 'megye_id'];

    public $timestamps = false;

    public function megye(): BelongsTo
    {
        return $this->belongsTo(Megye::class);
    }
}