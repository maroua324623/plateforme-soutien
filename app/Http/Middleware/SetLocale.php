<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Récupérer la langue depuis la session
        if (Session::has('locale')) {
            $locale = Session::get('locale');
        } else {
            $locale = 'fr'; // Langue par défaut
        }

        // Appliquer la langue
        App::setLocale($locale);

        // Ajouter la direction (RTL pour arabe)
        if ($locale === 'ar') {
            config(['app.direction' => 'rtl']);
        } else {
            config(['app.direction' => 'ltr']);
        }

        return $next($request);
    }
}
