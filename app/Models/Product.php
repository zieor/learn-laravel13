<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    //
    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'date',
        'active',
        'category_id',
    ];

    // Отключаем работу с полями created_at, updated_at
    public $timestamps = false;

    // Связь
    // M:1

    public function category(): BelongsTo{
        return $this->belongsTo(Category::class);
    }

    // 1:M

    public function photos(): HasMany{
        return $this->hasMany(Photo::class);
    }

}
