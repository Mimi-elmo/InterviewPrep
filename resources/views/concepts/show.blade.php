<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $concept->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                {{ $concept->difficultyLabel }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $concept->statusLabel }}
                            </span>
                        </div>
                        <a href="{{ route('domains.concepts.edit', [$domain, $concept]) }}" class="text-sm text-gray-600 hover:underline">
                            Modifier
                        </a>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $concept->title }}</h3>

                    <div class="prose max-w-none text-gray-700 whitespace-pre-line">{{ $concept->explanation }}</div>

                    <div class="mt-6 text-sm text-gray-500">
                        <a href="{{ route('domains.concepts.index', $domain) }}" class="hover:underline">← Retour aux concepts</a>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Questions d'entretien générées</h3>

                    <form method="POST" action="{{ route('questions.generate', $concept) }}" class="mb-6">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            Générer 5 questions
                        </button>
                    </form>

                    @forelse ($concept->generatedQuestions->sortByDesc('created_at') as $generation)
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-sm text-gray-500">Généré le {{ $generation->created_at->format('d/m/Y à H:i') }}</span>
                                <form method="POST" action="{{ route('questions.destroy', $generation) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm">Supprimer</button>
                                </form>
                            </div>
                            <ol class="list-decimal list-inside space-y-1 text-gray-700">
                                @foreach ($generation->questions as $question)
                                    <li>{{ $question }}</li>
                                @endforeach
                            </ol>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Aucune question générée pour ce concept.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>