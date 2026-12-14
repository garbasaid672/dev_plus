@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold mb-6">Gérer l'accès de l'assistant</h2>
            
            <p class="text-gray-600 mb-4">Sélectionnez les menus que l'assistant pourra accéder.</p>
            
            <form method="POST" action="{{ route('admin.assistant.access.update', $admin->id) }}">
                @csrf @method('PUT')
                
                <div class="space-y-4">
                    @foreach ($menus as $menu)
                        <div class="flex items-center">
                            <input class="form-check-input accent-primary-600 cursor-pointer" type="checkbox" name="menu_ids[]" value="{{ $menu->id }}" 
                                   {{ in_array($menu->id, $adminMenus) ? 'checked' : '' }}>
                            <label class="ml-3 text-gray-700 cursor-pointer">{{ $menu->name }}</label>
                        </div>
                    @endforeach
                </div>
                
                <div class="flex items-center justify-between">
                    <button type="submit" class="bg-primary-600 text-white font-bold py-2 px-4 rounded hover:bg-primary-700">
                        Enregistrer les accès
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection