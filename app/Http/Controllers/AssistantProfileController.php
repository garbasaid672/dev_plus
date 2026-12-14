<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\ProfileChangeRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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

        $request->validate([
            'email' => ['required', 'email', Rule::unique('users')->ignore(auth()->id())],
            'password' => 'sometimes|nullable|string|min:8',
        ]);

        $user = auth()->user();
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Créer une demande de changement en attente pour l'admin
        ProfileChangeRequest::create([
            'user_id' => $user->id,
            'field' => 'email',
            'new_value' => $request->email,
            'status' => 'pending',
            'admin_id' => auth()->user()->id, // ou l'admin associé selon votre logique
        ]);

        // Optionnel : notifier l'admin par email
        // Mail::to(auth()->user()->admin->email)->send(new ProfileChangeNotification($user, $request->email));

        return back()->with('success', 'Demande de changement envoyée à l\'admin en attente de validation.');
    }

    private function authorizeAssistantProfileAccess(): void
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User
                && $user->isAssistant()
                && Menu::isGrantedToAssistants('assistant_profile'),
            403,
        );
    }
}
