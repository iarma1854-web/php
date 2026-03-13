<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/', function () {
    if (session('error')) {
        return "<h1>Home Page</h1><p style='color:red'>" . session('error') . "</p>";
    }
    return "<h1>Home Page</h1><p>You are logged in as an active user.</p>";
})->name('home');

Route::get('/premium-content', function () {
    return "<h1>CONGRATULATIONS!</h1><p>If you see this, the Middleware allowed your request.</p>";
})->middleware('account.status');


Route::get('/set-suspended', function () {
    $user = User::first() ?? User::factory()->create(); 
    $user->status = 'suspended';
    $user->save();
    return "Status changed to suspended. <a href='/premium-content'>Click here to test the protection</a>";
});


Route::get('/set-active', function () {
    $user = User::first() ?? User::factory()->create();
    $user->status = 'active';
    $user->save();
    return "Status changed to active. <a href='/premium-content'>Click here to access premium content</a>";
});