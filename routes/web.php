<?php

use App\Models\Page;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $page = Page::first();

    return view('welcome', [
        'page' => $page,
    ]);
});
