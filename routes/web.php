<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirebaseController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {return view('welcome');});


    Route::get('/users', [FirebaseController::class, 'users'])->name('users');
    Route::get('/user/trajectory/{userId}', [FirebaseController::class, 'userTrajectory'])->name('user.trajectory');

    Route::get('/notifications',[NotificationController::class,'index'])->name('notifications');

    Route::get('/notifications/count', [NotificationController::class, 'count']);

Route::post('/login', [FirebaseController::class, 'login'])->name('login');

