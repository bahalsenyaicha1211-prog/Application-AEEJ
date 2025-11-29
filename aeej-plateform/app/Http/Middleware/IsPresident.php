<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsPresident
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Non authentifié'], 401);
        }

        // Vérifier si l'utilisateur a le rôle Président
        // via le poste dans le bureau ou directement via le role
        $hasRole = $user->role === 'president' || $user->role === 'President' ||
                   ($user->membre && $user->membre->bureau && 
                    in_array(strtolower($user->membre->bureau->poste), ['président', 'president']));

        if (!$hasRole) {
            return response()->json(['message' => 'Accès refusé. Vous devez être Président.'], 403);
        }

        return $next($request);
    }
}
