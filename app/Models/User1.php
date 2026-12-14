<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User1 extends Model
{
    public function profile()
    {
        return $this->hasOne(Profile1::class);
    }
}
