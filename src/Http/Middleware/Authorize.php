<?php

namespace Versioon\MenuBuilder\Http\Middleware;

use Laravel\Nova\Nova;
use Versioon\MenuBuilder\MenuBuilder;

class Authorize
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return \Illuminate\Http\Response
     */
    public function handle($request, $next)
    {
        $tool = collect(Nova::registeredTools())->first(fn ($tool) => $tool instanceof MenuBuilder);

        return optional($tool)->authorize($request) ? $next($request) : abort(403);
    }
}
