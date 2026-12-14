<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Thumbnail extends Model
{
    protected $fillable = [
        'path',
        'alt',
        'post_id',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
