<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class LogVisitorActivity
{
    public function handle(Request $request, Closure $next)
    {
        // On ne logue que les requêtes GET (pages) et on ignore l'admin/assets
        if ($request->isMethod('get') && !$request->ajax() && !$request->is('admin*') && !$request->is('build*')) {
            
            if (!preg_match('/\.(css|js|png|jpg|jpeg|gif|svg|ico|woff|woff2|ttf|eot)$/i', $request->path())) {
                
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'Visite',
                    'description' => 'Page : ' . ($request->path() == '/' ? 'Accueil' : $request->path()),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->header('User-Agent'),
                ]);
            }
        }

        return $next($request);
    }
}