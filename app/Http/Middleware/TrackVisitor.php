<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET') && ! $request->expectsJson() && ! $request->is('up', 'admin*', 'super-admin*')) {
            try {
                if (Schema::hasTable('visiteurs')) {
                    $sessionId = $request->hasSession() ? $request->session()->getId() : null;
                    $pageUrl = '/' . ltrim($request->path(), '/');

                    $alreadyLoggedRecently = Visitor::query()
                        ->where('session_id', $sessionId)
                        ->where('page_url', $pageUrl)
                        ->where('visited_at', '>=', now()->subMinutes(5))
                        ->exists();

                    if (! $alreadyLoggedRecently) {
                        Visitor::create([
                            'ip_address' => $request->ip(),
                            'session_id' => $sessionId,
                            'user_id' => Auth::id(),
                            'page_url' => $pageUrl,
                            'user_agent' => substr((string) $request->userAgent(), 0, 500),
                            'visited_at' => now(),
                        ]);
                    }
                }
            } catch (\Throwable) {
                // Never break visitor navigation if logging fails.
            }
        }

        return $response;
    }
}
