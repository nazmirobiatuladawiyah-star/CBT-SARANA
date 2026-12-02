<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== 'user') {
            return redirect()->route('home')
                ->with('error', 'Halaman ini hanya bisa diakses oleh pengguna.');
        }

        return $next($request);
    }
}
