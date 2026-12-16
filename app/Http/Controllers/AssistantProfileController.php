<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AssistantProfileController extends Controller
{
    public function edit(): View
    {
        $this->authorizeAssistantProfileAccess();

        return view('assistant.profile.edit', [
            'user' => auth()->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorizeAssistantProfileAccess();

        /** @var User $user */
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8'],
            'current_password' => ['required_with:password', 'nullable', 'string'],
        ]);

        if (filled($validated['password'] ?? null)
            && ! Hash::check($validated['current_password'] ?? '', $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Le mot de passe actuel est incorrect.',
            ]);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone_number = $validated['phone_number'] ?? null;

        if (filled($validated['password'] ?? null)) {
            $user->password = Hash::make($validated['password']);
        }

        $user->profile_completed_at = now();
        $user->save();

        return redirect()->intended('/admin')
            ->with('success', 'Votre compte a été mis à jour.');
    }

    private function authorizeAssistantProfileAccess(): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User && $user->isAssistant(), 403);
    }
}
