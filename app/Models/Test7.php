<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Test7 extends Model
{

    use HasFactory;
    //
    protected $fillable = [
        'surname',
        'name',
        'age',
        'price',
        'sex',
        'description',
        'paragraph',
        'email',
        'password',
        'phone',
        'address',
        'url',
        'mac',
        'ipv4',
        'username',
        'useragent',
        'image',
        'extension',
    ];
}
