<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mes Domaines') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-slate-900 italic">Mes Domaines</h3>
                    <p class="text-slate-500">Gérez vos catégories d'apprentissage</p>
                </div>
                <a href="{{ route('domains.create') }}" class="inline-flex items-center px-5 py-2.5 bg-brand-600 text-white font-bold rounded-xl hover:bg-brand-700 transition-all shadow-lg hover:shadow-brand-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Nouveau domaine
                </a>
            </div>

            @if($domains->isEmpty())
                <div class="bg-white rounded-3xl p-12 shadow-soft text-center max-w-2xl mx-auto border border-slate-100">
                    <p class="text-slate-500 mb-6">Aucun domaine créé pour le moment.</p>
                    <a href="{{ route('domains.create') }}" class="text-brand-600 font-bold hover:underline">Créer votre premier domaine →</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($domains as $domain)
                        <div class="group bg-white rounded-2xl shadow-soft border border-slate-100 overflow-hidden hover:border-brand-200 transition-all duration-300">
                            <div class="h-2" style="background-color: {{ $domain->color }}"></div>
                            <div class="p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <h4 class="text-xl font-bold text-slate-900">{{ $domain->name }}</h4>
                                    <div class="p-2 bg-slate-50 rounded-lg group-hover:bg-brand-50 transition-colors">
                                        <svg class="w-5 h-5 text-slate-400 group-hover:text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mb-8">
                                    <div class="p-3 bg-slate-50 rounded-xl">
                                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Concepts</p>
                                        <p class="text-lg font-bold text-slate-700">{{ $domain->concepts_count }}</p>
                                    </div>
                                    <div class="p-3 bg-emerald-50 rounded-xl">
                                        <p class="text-xs font-bold text-emerald-400 uppercase tracking-wider">Mastered</p>
                                        <p class="text-lg font-bold text-emerald-700">{{ $domain->mastered_count }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                                    <a href="{{ route('domains.concepts.index', $domain) }}" class="text-sm font-bold text-brand-600 hover:text-brand-700">Voir les concepts</a>
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('domains.edit', $domain) }}" class="p-2 text-slate-400 hover:text-brand-600 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <form method="POST" action="{{ route('domains.destroy', $domain) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 transition-colors" onclick="return confirm('Supprimer ce domaine ?')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>