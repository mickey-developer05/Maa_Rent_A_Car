<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class RecordCheckerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $table, $column, $column2 = null): Response
    {

        $value = request()->route()->parameter($column);

        $query = DB::table($table)->where($column, $value);

        if ($column2) {
            $query = $query->where($column2, auth()->user()->id);
        }

        if (! $query->exists()) {
            return back()->with('error', translate('Ops! Data not found.'));
        }

        return $next($request);
    }
}
