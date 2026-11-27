<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->guest(route('login'))
                ->with('warning', 'Silakan masuk (login) terlebih dahulu untuk melanjutkan.');
        }

        $user = $request->user();

        if (! empty($roles)) {
            $allowedRoles = [];
            foreach ($roles as $role) {
                foreach (explode(',', $role) as $r) {
                    $trimmed = trim($r);
                    $allowedRoles[] = $trimmed;
                    // Backward compatibility: owner <-> staff
                    if ($trimmed === 'owner') {
                        $allowedRoles[] = 'staff';
                    } elseif ($trimmed === 'staff') {
                        $allowedRoles[] = 'owner';
                    }
                }
            }

            if (! in_array($user->role, $allowedRoles, true)) {
                abort(403, 'Akses dibatasi. Anda tidak memiliki izin untuk peran ini.');
            }
        }

        return $next($request);
    }
}
