<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prod extends Model
{
    //
    protected $fillable = [
        'name',
        'description',
        'quantity',
        'price',
        'email',
        'cat_id',
    ];

    public function cat() : BelongsTo {
        return $this->belongsTo(Cat::class);
    }

}
