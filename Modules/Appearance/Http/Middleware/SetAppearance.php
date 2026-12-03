<?php

namespace Modules\Appearance\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Modules\Appearance\Support\Appearance;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the current user's language + direction to the request. Arabic
 * automatically flips the layout to RTL because the locale declares dir=rtl.
 */
class SetAppearance
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = Appearance::locale();

        App::setLocale($locale);
        Carbon::setLocale($locale);

        View::share('appearance_locale', $locale);
        View::share('appearance_dir', Appearance::dir($locale));
        View::share('appearance_is_rtl', Appearance::isRtl($locale));

        return $next($request);
    }
}
