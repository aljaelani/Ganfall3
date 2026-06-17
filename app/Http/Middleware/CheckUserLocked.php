<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserLocked
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek jika pengguna login dan status akunnya terkunci (is_locked == 1)
        if (Auth::check() && Auth::user()->is_locked) {
            
            // Set session flash message untuk notifikasi/alert
            session()->flash('lock_error', 'Akun anda telah di Non Aktif Ganfall Barbershop, Mohon hubungi admin.');
            
            // Tendang balik ke landing page
            return redirect()->route('home');
        }

        return $next($request);
    }
}