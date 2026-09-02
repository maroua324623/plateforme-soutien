<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

class ValidatePostSize
{
    protected $limit = 200 * 1024 * 1024; // 200 MB

    public function handle(Request $request, Closure $next)
    {
        $max = $this->limit;

        if ($max > 0 && $request->server('CONTENT_LENGTH') > $max) {
            throw new PostTooLargeException;
        }

        return $next($request);
    }
}
