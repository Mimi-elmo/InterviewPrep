<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mes Domaines') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('domains.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Nouveau domaine
                </a>
            </div>

            @if($domains->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        Aucun domaine créé. <a href="{{ route('domains.create') }}" class="text-blue-600 hover:underline">Créer votre premier domaine</a>.
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($domains as $domain)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="inline-block px-3 py-1 rounded-full text-white text-sm font-medium" style="background-color: {{ $domain->color }}">
                                        {{ $domain->name }}
                                    </span>
                                </div>

                                <div class="text-sm text-gray-600 mb-4">
                                    <p>{{ $domain->concepts_count }} concepts</p>
                                    <p>{{ $domain->mastered_count }} maîtrisés</p>
                                </div>

                                <div class="flex gap-2">
                                    <a href="{{ route('domains.concepts.index', $domain) }}" class="text-blue-600 hover:underline text-sm">Voir les concepts</a>
                                    <a href="{{ route('domains.edit', $domain) }}" class="text-gray-600 hover:underline text-sm">Modifier</a>
                                    <form method="POST" action="{{ route('domains.destroy', $domain) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-sm" onclick="return confirm('Supprimer ce domaine ?')">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>