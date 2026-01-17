<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get("/", [MainController::class, "index"]);

Route::get("/one_to_one", [MainController::class, "oneToOne"]);
Route::get("/one_to_many", [MainController::class, "oneToMany"]);
Route::get("/belongs_to", [MainController::class, "belongsTo"]);
Route::get("/many_to_many", [MainController::class, "manyToMany"]);
Route::get("/queries", [MainController::class, "runningQueries"]);
Route::get("/same_results", [MainController::class, "sameResults"]);
Route::get("/collections", [MainController::class, "collections"]);
Route::get("/serialization", [MainController::class, "serialization"]);