<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class SearchController extends Controller
{
    /**
     * Recherche des utilisateurs (élèves / professeurs) par nom ou email.
     *
     * Hypothèse : la table `users` a une colonne `role` (ex: 'admin', 'professeur', 'etudiant').
     * Si tes rôles sont gérés autrement (table pivot, package type Spatie/Permission...),
     * adapte uniquement la partie ->when('role', ...) ci-dessous.
     */
    public function users(Request $request)
    {
        $query = trim((string) $request->input('q', ''));

        $users = User::query()
            ->when($query !== '', function ($q) use ($query) {
                $q->where(function ($inner) use ($query) {
                    $inner->where('name', 'like', "%{$query}%")
                          ->orWhere('email', 'like', "%{$query}%");
                });
            })
            // Ne montre jamais l'utilisateur connecté dans ses propres résultats de recherche
            ->where('id', '!=', $request->user()->id)
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('search.users', [
            'users' => $users,
            'query' => $query,
        ]);
    }
}
