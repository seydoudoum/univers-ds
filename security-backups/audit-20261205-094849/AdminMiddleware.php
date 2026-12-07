<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Si l'utilisateur n'est pas connecté OU n'est pas admin
        if (!Auth::check() || !Auth::user()->is_admin) {
            // On le redirige vers la page de connexion admin
            return redirect()->route('admin.login')->with('error', 'Accès refusé. Veuillez vous connecter en tant qu\'administrateur.');
        }

        return $next($request);
    }
}