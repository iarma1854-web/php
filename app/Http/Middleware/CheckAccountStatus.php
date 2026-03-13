<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
   public function handle($request, $next)
{
    $user = \App\Models\User::first();

    if ($user && $user->status !== 'active') {
        return redirect()->route('home')->with('error', 'Access denied. Your account is ' . $user->status);
    }

    return $next($request);
}
}