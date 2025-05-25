<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AccountVerify
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $account = $user->accounts()->where('tracking', $request->route('tracking'))->first();

        if (!$account) {
            return response()->json([
                'status' => false,
                'message' => __('account not found')
            ], 404);
        }
        $request->merge(['account' => $account]);
        return $next($request);
    }
}
