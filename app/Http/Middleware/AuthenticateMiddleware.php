<?php

namespace App\Http\Middleware;

use App\Exceptions\Handler;
use Closure;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class AuthenticateMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  ...$request_access
     * @return mixed
     */
    public function handle($request, Closure $next, ...$request_access)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
        } catch (Exception $ex) {
            return $this->throwError($request, $ex);
        }

        if ($user === false) {
            return $this->throwError($request, new AuthorizationException('Token is invalid'));
        }

        // Allow logout without further permission checks
        if ($request->path() == 'auth/logout') {
            return $this->respond($next, $request, null);
        }

        if (!isset($user->role->access)) {
            return $this->throwError($request, new AccessDeniedHttpException('Sorry, the system is currently under maintenance'));
        }

        if ($user->status == -1) {
            return $this->throwError($request, new AccessDeniedHttpException('Your account was blocked'));
        }

        if ($user->status == 0) {
            return $this->throwError($request, new AccessDeniedHttpException('Your account is inactive'));
        }

        if ($request->method() == 'GET' && !$request->wantsJson()) {
            return $next($request);
        }

        $bypassSegments = ['import-example', 'export', 'download', 'download-template', 'download-attachment'];
        $pathParts = explode('/', $request->path());

        if (in_array($pathParts[1] ?? null, $bypassSegments) || in_array($pathParts[0] ?? null, $bypassSegments)) {
            return $next($request);
        }

        $skipAuthPaths = ['auth', 'dashboard', 'img-uploads', 'navigation', 'import-example', 'export', 'download', 'notifications'];
        if (in_array($pathParts[0], $skipAuthPaths)) {
            return $this->respond($next, $request, null);
        }

        if (!count($request_access) && isset($request->forceView)) {
            return $this->respond($next, $request, null);
        }

        $user_menu = $user->role->access;
        $menu = DB::table('navigations')->where(['link' => $pathParts[0]])->first(['action']);

        if (!$menu) {
            if ($user_menu[0] != '*') {
                return $this->throwError($request, new AccessDeniedHttpException('Access forbidden'));
            }
            return $this->respond($next, $request, null);
        }

        $menu_action = json_decode($menu->action ?? '[]') ?? [];
        $action = [];

        if ($user_menu[0] == '*') {
            foreach ($menu_action as $a) {
                $action[$a] = true;
            }
            return $this->respond($next, $request, $action);
        }

        $user_menu = collect($user_menu);
        $access_link = $user_menu->where('link', $pathParts[0])->first();

        if (!$access_link) {
            return $this->throwError($request, new AccessDeniedHttpException('Access forbidden'));
        }

        $action = $access_link;
        if (count($request_access)) {
            if (!isset($action[$request_access[0]]) || !$action[$request_access[0]]) {
                return $this->throwError($request, new AccessDeniedHttpException('Access forbidden'));
            }
        }

        return $this->respond($next, $request, $action);
    }

    private function respond(Closure $next, $request, $action)
    {
        $response = $next($request);
        $response->header('X-Access', base64_encode(json_encode($action)));
        return $response;
    }

    private function throwError($request, $throw)
    {
        $e = new Handler(app());
        return $e->render($request, $throw);
    }
}
