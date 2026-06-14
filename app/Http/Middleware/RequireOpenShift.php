<?php

namespace App\Http\Middleware;

use App\Models\Shift;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireOpenShift
{
    public function handle(Request $request, Closure $next): Response
    {
        // Only enforce for clerks
        if (auth()->user()?->role !== 'clerk') {
            return $next($request);
        }

        $openShift = Shift::where('user_id', auth()->id())->whereNull('closed_at')->exists();

        if (!$openShift) {
            return redirect()->route('shifts.open')
                ->with('warning', 'Please open a shift before using the POS.');
        }

        return $next($request);
    }
}
