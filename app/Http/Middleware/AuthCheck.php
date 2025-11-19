<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AuthCheck
{
    public function handle(Request $request, Closure $next)
    {
        $sessionId = $request->cookie('session_id');

        if (!$sessionId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $sessionsFile = storage_path('sessions.json');
        $sessions = json_decode(File::get($sessionsFile), true);

        foreach ($sessions as $s) {
            if ($s['session_id'] === $sessionId) {
                return $next($request);
            }
        }

        return response()->json(['message' => 'Invalid session'], 401);
    }
}
