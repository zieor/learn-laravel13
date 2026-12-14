<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            // Поле ID- первичный ключ, счетчик, беззнаковый bigint
            $table->id();
            // Поле name, с типом varchar(128), уникальный
            $table->string('name',128)->unique();
            // Поля created_at и update_at
            $table->timestamps();

            // Поле deleted_at
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
