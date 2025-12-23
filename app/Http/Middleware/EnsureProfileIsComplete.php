<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileIsComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Redirect to login if user is not authenticated
        if (!auth()->check()) {
            return redirect()->route('jobs.index')->with('error', 'Please log in to post a job.');
        }

        // Check if user's bio is empty
        if (empty(auth()->user()->bio)) {
            return redirect()->route('profile.edit')
                ->with('warning', 'Please complete your profile by adding a bio before posting a job.');
        }

        return $next($request);
    }
}
