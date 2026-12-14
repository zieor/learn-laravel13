<?php

use App\Http\Controllers\ApiController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\WorkerController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get("/products", [ApiController::class, "index"]);
Route::post("/products", [ApiController::class, "store"]);
Route::patch("/products/{product}", [ApiController::class, "update"]);
Route::delete("/products/{product}", [ApiController::class, "destroy"]);
Route::get("/products/{product}", [ApiController::class, "show"]);

Route::get("/students", [StudentController::class, "index"])->name("students.index");
Route::get("/students/{student?}", [StudentController::class, "show"])->name("students.show");

Route::get("/workers", [WorkerController::class, "index"])->name("workers.index");
Route::post("/workers", [WorkerController::class, "store"])->name("workers.store");
Route::patch("/workers/{worker}", [WorkerController::class, "update"])->name("workers.update");
Route::delete("/workers/{worker}", [WorkerController::class, "destroy"])->name("workers.destroy");
Route::get("/workers/{worker}", [WorkerController::class, "show"])->name("workers.show");



