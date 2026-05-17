<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditActivity
{
    /**
     * Log user activity for medical data audit trail.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log modifying requests when audit is enabled
        if (config('lan.audit_log', true) && auth()->check()) {
            if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
                $routeName = $request->route()?->getName() ?? $request->path();

                // Skip logging for trivial actions
                $skipRoutes = ['logout', 'lan.heartbeat', 'lan.poll'];
                if (in_array($routeName, $skipRoutes)) {
                    return $response;
                }

                AuditLog::record(
                    action: strtolower($request->method()),
                    description: "Route: {$routeName}",
                );
            }
        }

        return $response;
    }
}
