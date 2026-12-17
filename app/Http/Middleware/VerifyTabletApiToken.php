<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyTabletApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $expectedToken = (string) config('services.leflash_tablet.token', '');
        $providedToken = (string) $request->bearerToken();

        if ($expectedToken === '') {
            return response()->json([
                'success' => false,
                'message' => 'La connexion de la tablette n’est pas encore configurée sur le serveur.',
            ], 503);
        }

        if ($providedToken === '' || ! hash_equals($expectedToken, $providedToken)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé.',
            ], 401);
        }

        return $next($request);
    }
}
