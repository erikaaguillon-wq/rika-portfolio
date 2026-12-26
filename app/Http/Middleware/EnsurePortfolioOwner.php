<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortfolioOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $ownerEmail = config('portfolio.owner_email');

        if (! $user || ! $ownerEmail || strcasecmp($user->email, $ownerEmail) !== 0) {
            abort(403, 'Only the portfolio owner can manage projects.');
        }

        return $next($request);
    }
}