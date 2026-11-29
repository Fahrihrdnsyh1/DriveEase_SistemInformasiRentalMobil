<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Memeriksa apakah pengguna yang login memiliki minimal salah satu permission yang dibutuhkan.
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        // Mendukung pemisah koma (variadic Laravel) maupun pipe (|)
        $requiredPermissions = [];
        foreach ($permissions as $permission) {
            foreach (explode('|', $permission) as $slug) {
                $slug = trim($slug);
                if ($slug !== '') {
                    $requiredPermissions[] = $slug;
                }
            }
        }

        if (empty($requiredPermissions) || $user->hasAnyPermission($requiredPermissions)) {
            return $next($request);
        }

        $request->attributes->set('required_permissions', $requiredPermissions);

        abort(
            403,
            'Anda tidak memiliki hak akses untuk membuka halaman atau melakukan aksi ini. Izin yang dibutuhkan: '
                . implode(', ', $requiredPermissions)
        );
    }
}
