<?php

namespace App\Http\Controllers;

use App\Filament\Pages\AdminProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminProfileController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->isAdmin(), 403);

        $validated = $request->validate([
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->getKey())],
            'nom' => 'sometimes|string|max:255',
            'old_password' => ['required', 'current_password'],
            'password' => 'sometimes|nullable|string|min:8',
        ]);

        $user->email = $validated['email'];
        $user->nom = $validated['nom'] ?? $user->nom;

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->to(AdminProfile::getUrl(panel: 'admin'))
            ->with('success', 'Profil mis à jour avec succès.');
    }
}
