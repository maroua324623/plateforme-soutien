<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    public function switch($locale)
    {
        // Vérifier que la langue est supportée
        if (!in_array($locale, ['fr', 'ar'])) {
            $locale = 'fr';
        }

        // Stocker la langue en session
        Session::put('locale', $locale);

        // Rediriger vers la page précédente
        return redirect()->back();
    }
}
