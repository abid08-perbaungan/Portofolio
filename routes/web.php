<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/welcome', function () {
    return view('welcome');
});
Route::get('/portofolio', function () {
    return view('portofolio');
});
Route::get('/figma', function () {
    return view('figma');
})->name('projects.figma');

Route::get('/webbb', function () {
    return view('webbb');
})->name('projects.webbb');

Route::get('/poster', function () {
    return view('poster');
})->name('projects.poster');

