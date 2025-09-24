<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('home');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/headerhome', function () {
    return view('headerhome');
    })->name('headerhome');


    Route::get('/headerhome',[ProjectController::class,"index"])->name('headerhome');

    Route::get('/headercreate',[ProjectController::class,"createFromProject"])->name('headercreate');
    Route::get('/headeredit/{id}',[ProjectController::class,"updateFromProject"])->name('headeredit');

    Route::post('/headercreate/create',[ProjectController::class,"addProject"])->name('header.create');
    Route::post('/headeredit/edit/{id}',[ProjectController::class,"editProject"])->name('header.edit');

    Route::get('/headeredit/delete/{id}',[ProjectController::class,"deleteProject"])->name('headerdelete');
    Route::get('/headerProjectdetail/{id}',[ProjectController::class,"detailProject"])->name('headerProjectdetail');

    Route::post('/headertask/create',[TaskController::class,"addTask"])->name('header.taskcreate');
    Route::get('/headertaskcreate',[TaskController::class,"creatFormTask"])->name('headertaskcreate');
});
