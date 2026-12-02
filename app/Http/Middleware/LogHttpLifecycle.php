<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogHttpLifecycle
{
    public function handle(Request $request, Closure $next): Response
    {
        // リクエスト受信時
        \Log::info('=== Request received ===', [
            'method' => $request->method(),
            'url' => $request->url(),
            'input' => $request->except('password'),
        ]);

        // コントローラーを実行
        $response = $next($request);

        // レスポンス返却時
        \Log::info('=== Response sent ===', [
            'status' => $response->status(),
        ]);

        return $response;
    }
}
