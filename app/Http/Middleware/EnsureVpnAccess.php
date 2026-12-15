<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

class EnsureVpnAccess
{
    /**
     * Allow the request only when the client IP matches the configured VPN allowlist.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $allowedIps = config('vpn.allowed_ips', []);

        if ($allowedIps === []) {
            return $next($request);
        }

        if (! IpUtils::checkIp((string) $request->ip(), $allowedIps)) {
            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}
