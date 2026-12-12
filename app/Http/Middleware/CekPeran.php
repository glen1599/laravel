<?php
// Middleware pembatas route berdasarkan peran, contoh: ->middleware('peran:petugas')

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->peran, $peran, true)) {
            abort(403, 'Halaman ini hanya untuk peran: ' . implode(', ', $peran) . '.');
        }

        return $next($request);
    }
}
