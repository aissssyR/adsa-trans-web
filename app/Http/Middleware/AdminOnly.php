<?php
namespace App\Http\Middleware;
use Closure;
class AdminOnly {
    public function handle($request, Closure $next) {
        return $request->session()->get('admin') ? $next($request) : redirect('/login');
    }
}
