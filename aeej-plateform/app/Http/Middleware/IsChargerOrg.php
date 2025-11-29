<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsChargerOrg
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

        // Vérifier si l'utilisateur a le rôle Chargé d'Organisation
        // via le poste dans le bureau ou directement via le role
        $hasRole = $user->role === 'Organisation' || 
                   ($user->membre && $user->membre->bureau && 
                    in_array(strtolower($user->membre->bureau->poste), ['chargé organisation', 'charge organisation', 'organisation']));

        if (!$hasRole) {
            return response()->json(['message' => 'Accès refusé. Vous devez être Chargé d\'Organisation.'], 403);
        }

        return $next($request);
    }
}
