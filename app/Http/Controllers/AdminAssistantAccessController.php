<?php

namespace App\Http\Controllers;

use App\Filament\Pages\AdminAssistantAccess;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAssistantAccessController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $admin = $request->user();
        abort_unless($admin instanceof User && $admin->isAdmin(), 403);

        $validated = $request->validate([
            'menu_ids' => ['sometimes', 'array'],
            'menu_ids.*' => ['integer', 'exists:menus,id'],
        ]);

        DB::transaction(function () use ($admin, $validated): void {
            $admin->menuAccess()->sync($validated['menu_ids'] ?? []);
        });

        return redirect()->to(AdminAssistantAccess::getUrl(panel: 'admin'))
            ->with('success', 'Accès à l\'assistant mis à jour.');
    }
}
