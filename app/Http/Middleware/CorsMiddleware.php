<?php

namespace App\Http\Middleware;

use Closure;

class CorsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $bypassSegments = ['import-example', 'export', 'download', 'download-attachment'];
        if (in_array((explode('/', $request->path())[1] ?? null), $bypassSegments)) {
            return $next($request);
        }
        if (in_array((explode('/', $request->path())[2] ?? null), $bypassSegments)) {
            return $next($request);
        }

        $allowedOrigins = array_filter(array_map('trim', explode(',', env('CORS_ALLOWED_ORIGINS', 'https://alomos.ai,https://www.alomos.ai'))));
        $origin = $request->header('Origin') ?? '';
        $resolvedOrigin = in_array($origin, $allowedOrigins) ? $origin : '';

        $headers = [
            'Access-Control-Allow-Origin'      => $resolvedOrigin,
            'Vary'                             => 'Origin',
            'Access-Control-Allow-Methods'     => 'GET, POST, PATCH, PUT, DELETE, OPTIONS',
            'Access-Control-Allow-Credentials' => 'true',
            'Access-Control-Allow-Headers'     => 'Accept, Content-Type, Authorization, X-Requested-With, X-CSRF-TOKEN',
            'Access-Control-Expose-Headers'    => 'X-Access, Content-Disposition',
        ];

        if ($request->isMethod('OPTIONS')) {
            return response()->json([], 200, $headers);
        }

        $response = $next($request);
        if (!$request->wantsJson()) {
            return $response;
        }
        foreach ($headers as $key => $value) {
            $response->header($key, $value);
        }
        return $response;
    }
}
