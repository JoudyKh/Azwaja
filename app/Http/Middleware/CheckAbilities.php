<?php

namespace App\Http\Middleware;

use App\Constants\Constants;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CheckAbilities
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        $request->headers->set('Accept','application/vnd.api+json');
        $userRole=request()->user()->role->name;
        if ($role == Constants::ADMIN_ROLE &&( !in_array( $userRole ,[Constants::ADMIN_ROLE, Constants::SUPER_ADMIN_ROLE]))) {
            abort(Response::HTTP_FORBIDDEN, message: 'Not allowed to access this route ');
        }
        return $next($request);
    }
}
