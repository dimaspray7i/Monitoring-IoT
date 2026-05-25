<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    /**
     * Check if user has required permission
     * Supported: admin|operator|viewer
     */
    public function handle(Request $request, Closure $next, string $permission): mixed
    {
        if (!auth()->check()) {
            return redirect('login');
        }

        $user = auth()->user();
        $permissions = explode('|', $permission);

        foreach ($permissions as $perm) {
            match($perm) {
                'admin' => $user->isAdmin() && $next($request),
                'operator' => $user->isOperator() && $next($request),
                'viewer' => !abort(403),
                default => abort(403),
            };
        }

        return abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}
