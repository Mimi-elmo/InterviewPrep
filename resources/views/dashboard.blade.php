<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @forelse ($domains as $domain)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900">
                        <div class="stats-grid grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                            <div class="stat-card bg-gray-50 p-4 rounded-lg text-center">
                                <span class="stat-number block text-2xl font-bold text-gray-800">{{ $totalConcepts }}</span>
                                <span class="stat-label text-sm text-gray-500">Total concepts</span>
                            </div>
                            <div class="stat-card stat-mastered bg-green-50 p-4 rounded-lg text-center">
                                <span class="stat-number block text-2xl font-bold text-green-600">{{ $totalMastered }}</span>
                                <span class="stat-label text-sm text-green-500">Maîtrisés</span>
                            </div>
                            <div class="stat-card stat-progress bg-blue-50 p-4 rounded-lg text-center">
                                <span class="stat-number block text-2xl font-bold text-blue-600">{{ $totalInProgress }}</span>
                                <span class="stat-label text-sm text-blue-500">En cours</span>
                            </div>
                            <div class="stat-card stat-review bg-yellow-50 p-4 rounded-lg text-center">
                                <span class="stat-number block text-2xl font-bold text-yellow-600">{{ $totalToReview }}</span>
                                <span class="stat-label text-sm text-yellow-500">À revoir</span>
                            </div>
                        </div>

                        <div class="progress-section mb-6">
                            <p class="mb-2">Progression globale : <strong>{{ $masteryPercentage }}%</strong> maîtrisé</p>
                            <div class="progress-bar-bg bg-gray-200 rounded-full h-4">
                                <div class="progress-bar-fill bg-indigo-600 h-4 rounded-full transition-all duration-300" style="width: {{ $masteryPercentage }}%"></div>
                            </div>
                        </div>

                        <div class="highlights mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <span class="text-lg">🏆 Meilleur domaine :</span>
                                {{ $bestDomain ? $bestDomain->name . ' (' . $bestDomain->mastered_count . ' maîtrisés)' : 'Aucun domaine' }}
                            </div>
                            <div class="bg-red-50 p-4 rounded-lg">
                                <span class="text-lg">🔴 Plus à revoir :</span>
                                {{ $mostToReviewDomain ? $mostToReviewDomain->name . ' (' . $mostToReviewDomain->to_review_count . ' à revoir)' : 'Aucun domaine' }}
                            </div>
                            <div class="bg-indigo-50 p-4 rounded-lg">
                                <span class="text-lg">🤖 Questions générées :</span> {{ $totalQuestions }}
                            </div>
                        </div>

                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Domaines</h3>
                        <div class="space-y-4">
                            @foreach ($domains as $domain)
                                <div class="domain-row flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                    <span class="domain-badge px-3 py-1 rounded text-white text-sm font-medium" style="background-color: {{ $domain->color }}">
                                        {{ $domain->name }}
                                    </span>
                                    <span class="text-sm text-gray-600">{{ $domain->mastered_count }} / {{ $domain->concepts_count }} maîtrisés</span>
                                    <div class="flex-1 progress-bar-bg bg-gray-200 rounded-full h-2">
                                        @php
                                            $pct = $domain->concepts_count > 0
                                                ? round(($domain->mastered_count / $domain->concepts_count) * 100)
                                                : 0;
                                        @endphp
                                        <div class="progress-bar-fill bg-indigo-600 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <a href="{{ route('domains.concepts.index', $domain) }}" class="text-indigo-600 hover:underline text-sm">Voir les concepts →</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Bienvenue sur InterviewPrep !</h3>
                        <p class="text-gray-500 mb-6">Vous n'avez pas encore créé de domaine. Commencez par créer votre premier domaine pour organiser vos concepts.</p>
                        <a href="{{ route('domains.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            Créer mon premier domaine
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>