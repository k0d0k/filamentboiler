<?php

namespace Modules\Appearance\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Appearance\Support\Appearance;

/**
 * Persists appearance preferences chosen from the top-bar dropdown. Values are
 * stored in the session (works for guests) and on the user record (so the
 * choice follows the account across devices/sessions).
 */
class AppearanceController extends Controller
{
    public function locale(Request $request, string $locale): RedirectResponse
    {
        abort_unless(array_key_exists($locale, Appearance::locales()), 404);

        session(['locale' => $locale]);
        $request->user()?->forceFill(['locale' => $locale])->save();

        return back();
    }

    public function skin(Request $request, string $skin): RedirectResponse
    {
        abort_unless(array_key_exists($skin, Appearance::skins()), 404);

        session(['skin' => $skin]);
        $request->user()?->forceFill(['skin' => $skin])->save();

        return back();
    }

    public function mode(Request $request, string $mode): RedirectResponse
    {
        abort_unless(array_key_exists($mode, Appearance::modes()), 404);

        session(['theme_mode' => $mode]);
        $request->user()?->forceFill(['theme_mode' => $mode])->save();

        return back();
    }
}
