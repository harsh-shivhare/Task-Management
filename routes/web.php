<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/head',function(){
   return view('heading');
});  

Route::get('/registration',[App\Http\Controllers\HomeController::class,'registrationPage']);

Route::post('/registration-store',[App\Http\Controllers\HomeController::class,'registrationStore'])->name('registration-store');


Route::get('/task-add',[App\Http\Controllers\TaskController::class,'add']);

Route::post('/task-store',[App\Http\Controllers\TaskController::class,'store'])->name('task-store');

Route::get('/task-list',[App\Http\Controllers\TaskController::class,'list']);

Route::get('/task-delete/{id}',[App\Http\Controllers\TaskController::class,'delete'])->name('task-delete');