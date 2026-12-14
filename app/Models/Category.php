<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Для какой таюлицы данная модель
    protected $table = 'categories';

    // public $timestamps = false;

    // Поля для масового заполнения (все, кроме id, created_at, updated_at, deleted_at)
    protected $fillable = [
      'name',
    ];

    // Метод преобразет данные перед их сохранением в БД
    protected function casts(): array
    {
        return [
            /*
            'name' => 'required|string',
            'name' => Hash::make('name')
            */
        ];
    }

    // Методы для связи с другими таблицами

    //1:m

    public function products(){
        return $this->hasMany(Product::class);
    }

}
