<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'InterviewPrep') }} - Préparez vos entretiens sereinement</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800,900&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="relative min-h-screen flex flex-col overflow-hidden">
            <!-- Background Decoration -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[600px] bg-gradient-to-b from-brand-50 to-transparent -z-10"></div>
            <div class="absolute -top-[10%] -right-[5%] w-[40%] h-[40%] bg-brand-200/20 blur-[120px] rounded-full -z-10"></div>
            <div class="absolute top-[20%] -left-[5%] w-[30%] h-[30%] bg-indigo-200/20 blur-[100px] rounded-full -z-10"></div>

            <!-- Navigation -->
            <nav class="max-w-7xl mx-auto w-full px-6 py-8 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <x-application-logo class="w-10 h-10 text-brand-600" />
                    <span class="text-2xl font-black tracking-tight">Interview<span class="text-brand-600">Prep</span></span>
                </div>
                
                @if (Route::has('login'))
                    <div class="flex items-center space-x-6">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-bold text-slate-600 hover:text-brand-600 transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="font-bold text-slate-600 hover:text-brand-600 transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-6 py-3 bg-brand-600 text-white font-bold rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200">
                                    Commencer gratuitement
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </nav>

            <!-- Hero Section -->
            <main class="flex-grow flex items-center">
                <div class="max-w-7xl mx-auto px-6 py-20 w-full grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <div class="inline-flex items-center px-4 py-2 bg-brand-50 text-brand-700 rounded-full text-sm font-bold mb-8 animate-fade-in">
                            <span class="flex h-2 w-2 rounded-full bg-brand-500 mr-3 animate-pulse"></span>
                            Propulsé par l'Intelligence Artificielle
                        </div>
                        <h1 class="text-6xl lg:text-7xl font-black text-slate-900 leading-[1.1] mb-8">
                            Maîtrisez vos <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-indigo-600">Entretiens Techniques</span>
                        </h1>
                        <p class="text-xl text-slate-500 leading-relaxed mb-12 max-w-lg">
                            Organisez vos concepts, suivez votre progression et générez des questions d'entretien réalistes pour briller lors de votre prochain rendez-vous.
                        </p>
                        <div class="flex flex-col sm:flex-row items-center gap-6">
                            <a href="{{ route('register') }}" class="w-full sm:w-auto px-10 py-5 bg-brand-600 text-white font-bold rounded-2xl hover:bg-brand-700 transition-all shadow-2xl shadow-brand-200 text-center text-lg">
                                Créer mon compte
                            </a>
                            <a href="#features" class="font-bold text-slate-400 hover:text-slate-600 transition-colors flex items-center">
                                En savoir plus
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="relative">
                        <!-- Preview Card -->
                        <div class="bg-white rounded-[40px] shadow-2xl p-8 border border-slate-100 relative z-10 animate-float">
                            <div class="flex items-center justify-between mb-8">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 rounded-full bg-rose-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                                </div>
                                <div class="px-4 py-1.5 bg-slate-50 rounded-full text-[10px] font-black uppercase text-slate-400 tracking-widest">Preview Dashboard</div>
                            </div>
                            
                            <div class="space-y-6">
                                <div class="h-12 bg-slate-50 rounded-2xl w-3/4"></div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="h-24 bg-brand-50 rounded-3xl"></div>
                                    <div class="h-24 bg-emerald-50 rounded-3xl"></div>
                                </div>
                                <div class="space-y-3 pt-4">
                                    <div class="h-4 bg-slate-100 rounded-full w-full"></div>
                                    <div class="h-4 bg-slate-100 rounded-full w-5/6"></div>
                                    <div class="h-4 bg-slate-100 rounded-full w-4/6"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Decoration -->
                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-indigo-600/10 rounded-full blur-3xl"></div>
                        <div class="absolute -bottom-10 -left-10 w-60 h-60 bg-brand-600/10 rounded-full blur-3xl"></div>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="max-w-7xl mx-auto w-full px-6 py-12 flex flex-col md:flex-row justify-between items-center text-slate-400 text-sm border-t border-slate-100">
                <p>&copy; {{ date('Y') }} InterviewPrep. Tous droits réservés.</p>
                <div class="flex items-center space-x-8 mt-6 md:mt-0 font-bold">
                    <a href="#" class="hover:text-brand-600 transition-colors">Confidentialité</a>
                    <a href="#" class="hover:text-brand-600 transition-colors">Conditions</a>
                    <a href="#" class="hover:text-brand-600 transition-colors">GitHub</a>
                </div>
            </footer>
        </div>

        <style>
            @keyframes float {
                0% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
                100% { transform: translateY(0px); }
            }
            .animate-float {
                animation: float 6s ease-in-out infinite;
            }
            @keyframes fade-in {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in {
                animation: fade-in 1s ease-out forwards;
            }
        </style>
    </body>
</html>