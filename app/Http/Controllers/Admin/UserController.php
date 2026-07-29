<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\Stream;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->role, ['admin', 'professeur', 'etudiant'])) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $levels = Level::orderBy('order')->get();
        $streams = Stream::orderBy('name')->get();

        return view('admin.users.create', compact('levels', 'streams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'professeur', 'etudiant'])],
            'password' => ['required', 'confirmed', Password::defaults()],
            'level_id' => ['nullable', 'exists:levels,id'],
            'stream_id' => ['nullable', 'exists:streams,id'],
        ]);

        // Si le rôle n'est pas "etudiant", on force level_id et stream_id à null
        if ($request->role !== 'etudiant') {
            $validated['level_id'] = null;
            $validated['stream_id'] = null;
        }

        // Si le niveau n'a pas de filière (4ème CEM), on force stream_id à null
        if ($request->level_id) {
            $level = Level::find($request->level_id);
            if ($level && !$level->has_streams) {
                $validated['stream_id'] = null;
            }
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
            'level_id' => $validated['level_id'] ?? null,
            'stream_id' => $validated['stream_id'] ?? null,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user)
    {
        $levels = Level::orderBy('order')->get();
        $streams = Stream::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'levels', 'streams'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'professeur', 'etudiant'])],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'level_id' => ['nullable', 'exists:levels,id'],
            'stream_id' => ['nullable', 'exists:streams,id'],
        ]);

        // Si le rôle n'est pas "etudiant", on force level_id et stream_id à null
        if ($request->role !== 'etudiant') {
            $validated['level_id'] = null;
            $validated['stream_id'] = null;
        }

        // Si le niveau n'a pas de filière (4ème CEM), on force stream_id à null
        if ($request->level_id) {
            $level = Level::find($request->level_id);
            if ($level && !$level->has_streams) {
                $validated['stream_id'] = null;
            }
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->level_id = $validated['level_id'] ?? null;
        $user->stream_id = $validated['stream_id'] ?? null;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        // Sécurité : un admin ne peut pas se supprimer lui-même
        if ($user->is(Auth::user())) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}
