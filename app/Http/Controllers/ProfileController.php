<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $view = $user->role === 'professeur' ? 'professeur.profile.edit' : 'etudiant.profile.edit';

        // Charger les niveaux et filières pour le formulaire
        $levels = Level::orderBy('order')->get();
        $streams = \App\Models\Stream::orderBy('name')->get();

        return view($view, compact('user', 'levels', 'streams'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'  => 'nullable|string|max:20',
            'bio'    => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:2048',
            'level_id'  => 'nullable|exists:levels,id',
            'stream_id' => 'nullable|exists:streams,id',
        ]);

        // Si le niveau n'a pas de filière (4ème CEM), on force stream_id à null
        if ($request->filled('level_id')) {
            $level = Level::find($request->level_id);
            if ($level && !$level->has_streams) {
                $data['stream_id'] = null;
            }
        }

        // Gestion de l'avatar
        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $request->user()->update([
            'password' => bcrypt($request->password),
        ]);

        return back()->with('success', 'Mot de passe modifié.');
    }

    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
