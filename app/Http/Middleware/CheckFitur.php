<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckFitur
{
  /**
   * Handle an incoming request.
   *
   * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
   */
  public function handle(Request $request, Closure $next, string $kode): Response
  {
    if (!\App\Helpers\FiturHelper::punya($kode)) {
      if ($request->expectsJson()) {
        return response()->json(['message' => 'Fitur ini tidak tersedia untuk sekolah Anda, Silahkan Hubungi Admin'], 403);
      }
      abort(403, 'Fitur ini tidak tersedia untuk sekolah Anda.');
    }
    return $next($request);
  }
}
