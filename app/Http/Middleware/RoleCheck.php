<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleCheck
{
    public function handle($request, Closure $next, ...$roles)
{
    $user = auth()->user();
    if (!$user || !in_array($user->role->name, $roles)) {
        return response()->json(['error'=>'Unauthorized'], 403);
    }
    return $next($request);
}

}
