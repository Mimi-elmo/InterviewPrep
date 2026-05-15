<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @if($domains->isNotEmpty())
                <!-- Stats Overview -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white p-6 rounded-2xl shadow-soft border border-slate-100 flex items-center space-x-4">
                        <div class="p-3 bg-brand-50 rounded-xl">
                            <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Concepts</p>
                            <p class="text-2xl font-bold text-slate-900">{{ $totalConcepts }}</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-soft border border-slate-100 flex items-center space-x-4">
                        <div class="p-3 bg-emerald-50 rounded-xl">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">Mastered</p>
                            <p class="text-2xl font-bold text-emerald-600">{{ $totalMastered }}</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-soft border border-slate-100 flex items-center space-x-4">
                        <div class="p-3 bg-amber-50 rounded-xl">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">To Review</p>
                            <p class="text-2xl font-bold text-amber-600">{{ $totalToReview }}</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-soft border border-slate-100 flex items-center space-x-4">
                        <div class="p-3 bg-indigo-50 rounded-xl">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-500">AI Questions</p>
                            <p class="text-2xl font-bold text-indigo-600">{{ $totalQuestions }}</p>
                        </div>
                    </div>
                </div>

                <!-- Overall Progress & Highlights -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 bg-white p-8 rounded-2xl shadow-soft border border-slate-100">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold text-slate-900">Global Mastery</h3>
                            <span class="px-3 py-1 bg-brand-50 text-brand-700 rounded-full text-sm font-semibold">{{ $masteryPercentage }}%</span>
                        </div>
                        <div class="relative pt-1">
                            <div class="overflow-hidden h-4 mb-4 text-xs flex rounded-full bg-slate-100">
                                <div style="width:{{ $masteryPercentage }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-brand-500 transition-all duration-500 ease-out"></div>
                            </div>
                        </div>
                        <p class="text-sm text-slate-500 mt-2">Keep going! You're making great progress in your interview preparation.</p>
                    </div>

                    <div class="bg-brand-600 p-8 rounded-2xl shadow-lg text-white">
                        <h3 class="text-lg font-bold mb-4 opacity-90">Quick Insights</h3>
                        <div class="space-y-4">
                            @if($bestDomain)
                            <div class="flex items-start space-x-3">
                                <div class="mt-1">🏆</div>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider opacity-70">Top Performance</p>
                                    <p class="text-sm font-bold">{{ $bestDomain->name }}</p>
                                </div>
                            </div>
                            @endif
                            @if($mostToReviewDomain)
                            <div class="flex items-start space-x-3">
                                <div class="mt-1">🎯</div>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider opacity-70">Focus Needed</p>
                                    <p class="text-sm font-bold">{{ $mostToReviewDomain->name }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Domains Grid -->
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-slate-900">Your Study Domains</h3>
                        <a href="{{ route('domains.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Manage all →</a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($domains as $domain)
                            <div class="group bg-white p-6 rounded-2xl shadow-soft border border-slate-100 hover:border-brand-200 transition-all duration-200">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-3 h-3 rounded-full" style="background-color: {{ $domain->color }}"></div>
                                        <h4 class="font-bold text-slate-900 group-hover:text-brand-600 transition-colors">{{ $domain->name }}</h4>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400">{{ $domain->mastered_count }}/{{ $domain->concepts_count }} Mastered</span>
                                </div>
                                <div class="overflow-hidden h-1.5 mb-4 rounded-full bg-slate-100">
                                    @php
                                        $pct = $domain->concepts_count > 0 ? round(($domain->mastered_count / $domain->concepts_count) * 100) : 0;
                                    @endphp
                                    <div style="width:{{ $pct }}%" class="h-full bg-brand-500 rounded-full transition-all duration-300"></div>
                                </div>
                                <a href="{{ route('domains.concepts.index', $domain) }}" class="inline-flex items-center text-sm font-semibold text-slate-600 hover:text-brand-600 group-hover:translate-x-1 transition-transform">
                                    Start Reviewing <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="bg-white rounded-3xl p-12 shadow-soft text-center max-w-2xl mx-auto border border-slate-100">
                    <div class="w-20 h-20 bg-brand-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">Ready to level up?</h3>
                    <p class="text-slate-500 mb-8">Start by creating your first domain to organize your interview preparation concepts.</p>
                    <a href="{{ route('domains.create') }}" class="inline-flex items-center px-6 py-3 bg-brand-600 text-white font-bold rounded-xl hover:bg-brand-700 transition-all shadow-lg hover:shadow-brand-200">
                        Create First Domain
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>