<?php

use Illuminate\Support\Facades\Route;

// Main route - serves React app


// Catch-all route for React Router - MUST BE LAST
// This allows React Router to handle ALL client-side routing
// IMPORTANT: Exclude 'api' routes so they're not caught by this
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '^(?!api).*');

