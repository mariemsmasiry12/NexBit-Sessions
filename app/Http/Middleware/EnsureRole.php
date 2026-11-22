<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** الاستخدام: EnsureRole::class.':student' أو ':admin,advisor,super_admin' */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $allowed = array_filter(array_map(fn (string $r) => Role::tryFrom($r), $roles));

        abort_unless($user && $user->hasRole(...$allowed), 403, 'مش مسموحلك تدخل الصفحة دي.');

        return $next($request);
    }
}
