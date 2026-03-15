<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        $available = ['en', 'ar'];

        if (! in_array($locale, $available, true)) {
            $locale = config('app.locale');
        }

        session(['locale' => $locale]);
        app()->setLocale($locale);

        return back();
    }
}
