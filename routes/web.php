<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;


// Redirect root url to the books list
Route::get('/' ,fn () =>redirect() ->route('books.index')) -> name('home');
Route::view('/about','about')->name('about');


// Register standard RESTful CRUD routes (index, create, store, show, edit, update, destroy)
Route::resource('books', BookController::class);
Route::resource('members', MemberController::class);

