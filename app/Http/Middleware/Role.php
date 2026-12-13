<?php
namespace App\Http\Middleware;
use Closure;
class Role {
    public function handle($r, Closure $next, ...$roles) {
        abort_unless(in_array($r->user()->role, $roles), 403);
        return $next($r);
    }
}
