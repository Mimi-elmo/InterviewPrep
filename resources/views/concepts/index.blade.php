<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Concepts') }} — {{ $domain->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <a href="{{ route('domains.index') }}" class="text-gray-600 hover:underline text-sm">← Retour aux domaines</a>
                <a href="{{ route('domains.concepts.create', $domain) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Nouveau concept
                </a>
            </div>

            <form method="GET" action="{{ route('domains.concepts.index', $domain) }}" class="mb-6 bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                <div class="flex gap-4 items-end">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select name="status" id="status" class="rounded-md border-gray-300 shadow-sm" onchange="this.form.submit()">
                            <option value="">Tous</option>
                            <option value="to_review" @selected(request('status') === 'to_review')>À revoir</option>
                            <option value="in_progress" @selected(request('status') === 'in_progress')>En cours</option>
                            <option value="mastered" @selected(request('status') === 'mastered')>Maîtrisé</option>
                        </select>
                    </div>
                    <div>
                        <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-1">Difficulté</label>
                        <select name="difficulty" id="difficulty" class="rounded-md border-gray-300 shadow-sm" onchange="this.form.submit()">
                            <option value="">Toutes</option>
                            <option value="junior" @selected(request('difficulty') === 'junior')>Junior</option>
                            <option value="mid" @selected(request('difficulty') === 'mid')>Mid</option>
                            <option value="senior" @selected(request('difficulty') === 'senior')>Senior</option>
                        </select>
                    </div>
                    @if(request('status') || request('difficulty'))
                        <a href="{{ route('domains.concepts.index', $domain) }}" class="text-red-600 text-sm hover:underline">Réinitialiser</a>
                    @endif
                </div>
            </form>

            @if($concepts->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        Aucun concept dans ce domaine.
                        <a href="{{ route('domains.concepts.create', $domain) }}" class="text-blue-600 hover:underline">Créer le premier</a>.
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Difficulté</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($concepts as $concept)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('domains.concepts.show', [$domain, $concept]) }}" class="text-blue-600 hover:underline font-medium">
                                            {{ $concept->title }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $concept->difficultyLabel }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <form method="POST" action="{{ route('concepts.updateStatus', $concept) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="rounded-md border-gray-300 shadow-sm text-sm">
                                                <option value="to_review" @selected($concept->status === 'to_review')>À revoir</option>
                                                <option value="in_progress" @selected($concept->status === 'in_progress')>En cours</option>
                                                <option value="mastered" @selected($concept->status === 'mastered')>Maîtrisé</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm flex gap-3">
                                        <a href="{{ route('domains.concepts.edit', [$domain, $concept]) }}" class="text-gray-600 hover:underline">Modifier</a>
                                        <form method="POST" action="{{ route('domains.concepts.destroy', [$domain, $concept]) }}" onsubmit="return confirm('Archiver ce concept ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="mt-4 text-right">
                <a href="{{ route('concepts.archived') }}" class="text-gray-500 hover:underline text-sm">Concepts archivés</a>
            </div>
        </div>
    </div>
</x-app-layout>