<?php

use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;
use PhpParser\Builder\Property;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Properties
Route::get('/', [PropertyController::class, "index"])->name("properties.index");

Route::post('/properties', [PropertyController::class, "store"])->name("properties.store");

Route::get('/properties/create', [PropertyController::class, "create"])->name("properties.create");
Route::get('/properties/{id}/edit', [PropertyController::class, "edit"])->name("properties.edit");

Route::get('/properties/{id}', [PropertyController::class, "show"])->name("properties.show"); // name=> is just a shortcuts
Route::put('/properties/{id}', [PropertyController::class, "update"])->name("properties.update");
Route::delete('/properties/{id}', [PropertyController::class, "destroy"])->name("properties.destroy");
