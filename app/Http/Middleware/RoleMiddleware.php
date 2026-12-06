<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $roleMap = [
            'admin'   => 1,
            'panitia' => 2,
            'jamaah'  => 3,
        ];

       
        $allowedRoleIds = [];
        foreach ($roles as $role) {
            if (isset($roleMap[$role])) {
                $allowedRoleIds[] = $roleMap[$role];
            }
        }
        
        if (!in_array((int) Auth::user()->role_id, $allowedRoleIds, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman ini.');
        }

        return $next($request);
    }
}