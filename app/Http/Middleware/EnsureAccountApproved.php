<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountApproved
{
    /**
     * @var list<string>
     */
    private const ALLOWED_ROUTE_NAMES = [
        'approval.pending',
        'logout',
    ];

    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user === null) {
            return $next($request);
        }

        if ($user->isApproved()) {
            return $next($request);
        }

        $name = $request->route()?->getName();
        if ($name !== null && in_array($name, self::ALLOWED_ROUTE_NAMES, true)) {
            return $next($request);
        }

        return redirect()->route('approval.pending');
    }
}
