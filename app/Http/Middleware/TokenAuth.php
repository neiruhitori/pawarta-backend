<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        $authorizationHeader = $request->header('Authorization');

        if (!$authorizationHeader) {
            return response()->json(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        if (preg_match('/Bearer\s(\S+)/', $authorizationHeader, $matches)) {
            $token = $matches[1];
        } else {
            return response()->json(['success' => false, 'message' => 'Format Authorization tidak valid'], 401);
        }

        $tokenExists = DB::table('user_tokens')->where('token', $token)->exists();

        if (!$tokenExists) {
            return response()->json(['success' => false, 'message' => 'Token tidak valid'], 401);
        }

        return $next($request);
    }
}
