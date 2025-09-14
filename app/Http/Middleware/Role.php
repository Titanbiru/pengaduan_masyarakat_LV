<?php

namespace App\Http\Middleware;

use Closure;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Role
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (Auth::guard('petugas')->check()) {
            if (Auth::guard('petugas')->user()->level === $role) {
                return $next($request);
            }
            return redirect('/login/petugas')->with('error', 'Unauthorized access for this role');
        }

        // Cek guard masyarakat
        if (Auth::guard('masyarakat')->check() && $role === 'masyarakat') {
            return $next($request);
        }

        // Fallback ke login yang sesuai dengan guard
        if ($request->is('login/petugas')) {
            return redirect('/login/petugas')->with('error', 'Please login as a petugas');
        }
        return redirect('/login/masyarakat')->with('error', 'Please login as a masyarakat');
    }
}
