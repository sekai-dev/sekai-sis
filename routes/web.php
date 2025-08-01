<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('sis.index');
});

Route::get('/mentors', function () {
    return view('sis.mentors');
});



