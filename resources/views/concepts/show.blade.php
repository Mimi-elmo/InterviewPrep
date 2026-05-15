<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $concept->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Concept Header & Content -->
            <div class="bg-white rounded-3xl shadow-soft border border-slate-100 overflow-hidden">
                <div class="p-8 md:p-12">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
                        <div>
                            <div class="flex items-center space-x-2 text-sm font-medium text-slate-400 mb-2">
                                <a href="{{ route('domains.concepts.index', $domain) }}" class="hover:text-brand-600 transition-colors">{{ $domain->name }}</a>
                                <span>/</span>
                                <span class="text-slate-600">Concept</span>
                            </div>
                            <h3 class="text-3xl font-extrabold text-slate-900 leading-tight">{{ $concept->title }}</h3>
                        </div>
                        <div class="flex items-center space-x-3">
                            @php
                                $diffColor = match($concept->difficulty) {
                                    'junior' => 'bg-emerald-50 text-emerald-700',
                                    'mid' => 'bg-amber-50 text-amber-700',
                                    'senior' => 'bg-rose-50 text-rose-700',
                                    default => 'bg-slate-100 text-slate-700'
                                };
                            @endphp
                            <span class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest {{ $diffColor }}">
                                {{ $concept->difficultyLabel }}
                            </span>
                            <a href="{{ route('domains.concepts.edit', [$domain, $concept]) }}" class="p-2.5 bg-slate-50 text-slate-400 hover:text-brand-600 hover:bg-brand-50 rounded-xl transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="prose prose-slate prose-lg max-w-none prose-headings:font-bold prose-a:text-brand-600 prose-pre:bg-slate-900 prose-pre:rounded-2xl shadow-inner-sm p-1 bg-slate-50/30 rounded-2xl">
                        <div class="p-6 md:p-8 bg-white rounded-xl shadow-sm border border-slate-100">
                            {{ $concept->explanation }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- AI Question Generation -->
            <div class="bg-slate-900 rounded-3xl shadow-xl overflow-hidden text-white">
                <div class="p-8 md:p-12">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-12">
                        <div class="max-w-xl">
                            <h3 class="text-2xl font-bold mb-3 flex items-center">
                                <span class="mr-3 p-2 bg-brand-500/20 rounded-lg">🤖</span>
                                Prêt pour l'entretien ?
                            </h3>
                            <p class="text-slate-400">Générez des questions d'entretien personnalisées basées sur ce concept pour tester vos connaissances.</p>
                        </div>
                        <form method="POST" action="{{ route('questions.generate', $concept) }}">
                            @csrf
                            <button type="submit" class="w-full md:w-auto px-8 py-4 bg-brand-600 hover:bg-brand-500 text-white font-bold rounded-2xl transition-all shadow-lg shadow-brand-900/20 active:scale-95 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                Générer 5 questions
                            </button>
                        </form>
                    </div>

                    <div class="space-y-6">
                        @forelse ($concept->generatedQuestions->sortByDesc('created_at') as $generation)
                            <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden transition-all hover:bg-white/[0.07]">
                                <div class="p-6 flex items-center justify-between border-b border-white/5">
                                    <div class="flex items-center text-slate-400 text-xs font-bold uppercase tracking-wider">
                                        <svg class="w-4 h-4 mr-2 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ $generation->created_at->format('d M Y') }} — {{ $generation->created_at->format('H:i') }}
                                    </div>
                                    <form method="POST" action="{{ route('questions.destroy', $generation) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-500 hover:text-rose-400 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                                <div class="p-8">
                                    <ul class="space-y-4">
                                        @foreach ($generation->questions as $index => $question)
                                            <li class="flex items-start group/q">
                                                <span class="flex-shrink-0 w-8 h-8 bg-brand-500/10 text-brand-400 rounded-lg flex items-center justify-center font-bold text-sm mr-4 group-hover/q:bg-brand-500 group-hover/q:text-white transition-all">
                                                    {{ $index + 1 }}
                                                </span>
                                                <p class="text-slate-300 leading-relaxed group-hover/q:text-white transition-colors">{{ $question }}</p>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @empty
                            <div class="py-12 text-center">
                                <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-white/5">
                                    <svg class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <p class="text-slate-500 font-medium">Préparez vos questions d'entretien dès maintenant !</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="flex justify-start">
                <a href="{{ route('domains.concepts.index', $domain) }}" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-brand-600 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Retour aux concepts
                </a>
            </div>
        </div>
    </div>
</x-app-layout>