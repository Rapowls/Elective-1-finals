<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AnnouncementController;
use App\Models\Announcement;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::view('/', 'home')->name('home');
Route::view('/portal', 'portal')->name('portal');
Route::view('/about', 'about')->name('about');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| STUDENT
|--------------------------------------------------------------------------
*/
Route::get('/student/home', function () {
    $announcements = Announcement::latest()->get();
    return view('student.home', compact('announcements'));
})->name('student.home');

/*
|--------------------------------------------------------------------------
| STAFF
|--------------------------------------------------------------------------
*/
Route::get('/staff/home', function () {
    $announcements = Announcement::latest()->get();
    return view('staff.home', compact('announcements'));
})->name('staff.home');

Route::post('/staff/announcements', [AnnouncementController::class, 'store'])
    ->name('staff.announcements.store');
