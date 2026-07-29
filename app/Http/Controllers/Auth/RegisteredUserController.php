<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\User;

use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $levels = Level::with('streams')->orderBy('order')->get();
        return view('auth.register', compact('levels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|string|lowercase|email|max:255|unique:' . User::class,
            'password'  => ['required', 'confirmed', Rules\Password::defaults()],
            'level_id'  => ['required', 'exists:levels,id'],
            'stream_id' => [
                'nullable',
                Rule::exists('streams', 'id'),
                function ($attribute, $value, $fail) use ($request) {
                    $level = Level::find($request->level_id);
                    if ($level && $level->has_streams && !$value) {
                        $fail('La filière est obligatoire pour ce niveau.');
                    }
                    if ($level && $level->has_streams && $value) {
                        $validStream = $level->streams()->where('streams.id', $value)->exists();
                        if (!$validStream) {
                            $fail('Cette filière n\'appartient pas au niveau sélectionné.');
                        }
                    }
                    if ($level && !$level->has_streams && $value) {
                        $fail('Ce niveau ne possède pas de filière.');
                    }
                },
            ],
        ]);

        $user = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'role'        => 'etudiant',
            'level_id'    => $request->level_id,
            'stream_id'   => $request->stream_id,
            'school_year' => now()->month >= 9
                ? now()->year . '-' . (now()->year + 1)
                : (now()->year - 1) . '-' . now()->year,
        ]);

        event(new Registered($user));

        // ❌ NE PAS CONNECTER L'UTILISATEUR ICI
        // Auth::login($user);

        // ✅ Rediriger vers la page de vérification email
        return redirect()->route('verification.notice');
    }
}
