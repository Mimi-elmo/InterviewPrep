<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Concepts') }} — {{ $domain->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center space-x-2 text-sm font-medium text-slate-400 mb-1">
                        <a href="{{ route('domains.index') }}" class="hover:text-brand-600 transition-colors">Domaines</a>
                        <span>/</span>
                        <span class="text-slate-600">{{ $domain->name }}</span>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900">Concepts</h3>
                </div>
                <a href="{{ route('domains.concepts.create', $domain) }}" class="inline-flex items-center px-5 py-2.5 bg-brand-600 text-white font-bold rounded-xl hover:bg-brand-700 transition-all shadow-lg hover:shadow-brand-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Nouveau concept
                </a>
            </div>

            <!-- Filters -->
            <div class="bg-white p-6 rounded-2xl shadow-soft border border-slate-100">
                <form method="GET" action="{{ route('domains.concepts.index', $domain) }}" class="flex flex-wrap items-end gap-6">
                    <div class="flex-1 min-w-[200px]">
                        <label for="status" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Filtrer par Statut</label>
                        <select name="status" id="status" class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 transition-all" onchange="this.form.submit()">
                            <option value="">Tous les statuts</option>
                            <option value="to_review" @selected(request('status') === 'to_review')>À revoir</option>
                            <option value="in_progress" @selected(request('status') === 'in_progress')>En cours</option>
                            <option value="mastered" @selected(request('status') === 'mastered')>Maîtrisé</option>
                        </select>
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label for="difficulty" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Filtrer par Difficulté</label>
                        <select name="difficulty" id="difficulty" class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 transition-all" onchange="this.form.submit()">
                            <option value="">Toutes les difficultés</option>
                            <option value="junior" @selected(request('difficulty') === 'junior')>Junior</option>
                            <option value="mid" @selected(request('difficulty') === 'mid')>Mid</option>
                            <option value="senior" @selected(request('difficulty') === 'senior')>Senior</option>
                        </select>
                    </div>
                    @if(request('status') || request('difficulty'))
                        <a href="{{ route('domains.concepts.index', $domain) }}" class="px-4 py-2.5 text-sm font-bold text-rose-600 hover:text-rose-700 transition-colors">
                            Réinitialiser
                        </a>
                    @endif
                </form>
            </div>

            @if($concepts->isEmpty())
                <div class="bg-white rounded-3xl p-12 shadow-soft text-center border border-slate-100">
                    <p class="text-slate-500">Aucun concept trouvé avec ces critères.</p>
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-soft border border-slate-100 overflow-hidden">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Concept</th>
                                <th class="px-8 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Difficulté</th>
                                <th class="px-8 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Maîtrise</th>
                                <th class="px-8 py-4 text-right text-xs font-bold text-slate-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($concepts as $concept)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-8 py-5">
                                        <a href="{{ route('domains.concepts.show', [$domain, $concept]) }}" class="text-base font-bold text-slate-900 hover:text-brand-600 transition-colors">
                                            {{ $concept->title }}
                                        </a>
                                    </td>
                                    <td class="px-8 py-5">
                                        @php
                                            $diffColor = match($concept->difficulty) {
                                                'junior' => 'bg-emerald-50 text-emerald-700',
                                                'mid' => 'bg-amber-50 text-amber-700',
                                                'senior' => 'bg-rose-50 text-rose-700',
                                                default => 'bg-slate-100 text-slate-700'
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $diffColor }}">
                                            {{ $concept->difficultyLabel }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5">
                                        <form method="POST" action="{{ route('concepts.updateStatus', $concept) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="text-sm rounded-lg border-slate-200 focus:border-brand-500 focus:ring-brand-500 bg-transparent transition-all py-1">
                                                <option value="to_review" @selected($concept->status === 'to_review')>À revoir</option>
                                                <option value="in_progress" @selected($concept->status === 'in_progress')>En cours</option>
                                                <option value="mastered" @selected($concept->status === 'mastered')>Maîtrisé</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <div class="flex items-center justify-end space-x-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <a href="{{ route('domains.concepts.edit', [$domain, $concept]) }}" class="p-2 text-slate-400 hover:text-brand-600 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            <form method="POST" action="{{ route('domains.concepts.destroy', [$domain, $concept]) }}" onsubmit="return confirm('Archiver ce concept ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 transition-colors">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="flex justify-end">
                <a href="{{ route('concepts.archived') }}" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-brand-600 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    Voir les concepts archivés
                </a>
            </div>
        </div>
    </div>
</x-app-layout>