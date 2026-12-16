<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAssistantProfileCompleted
{
    /**
     * À sa première connexion au back-office, l’assistant doit d’abord
     * compléter la modification de son compte avant d’accéder aux menus.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($request->isMethod('GET')
            && $user instanceof User
            && $user->isAssistant()
            && $user->profile_completed_at === null
            && ! $request->routeIs('assistant.profile.*')
            && ! $request->routeIs('filament.admin.auth.logout')) {
            return redirect()->route('assistant.profile.edit')->with('success', 'Bienvenue ! Modifiez votre compte pour continuer.');
        }

        return $next($request);
    }
}
