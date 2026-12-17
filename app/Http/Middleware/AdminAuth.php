<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $r, Closure $next)
    {
        $pass = (string) config('adsa.admin_password');
        if ($pass === '' || !hash_equals((string) config('adsa.admin_user'), (string) $r->getUser())
            || !hash_equals($pass, (string) $r->getPassword())) {
            return response('Login diperlukan', 401, ['WWW-Authenticate' => 'Basic realm="Adsa Admin"']);
        }
        return $next($r);
    }
}
