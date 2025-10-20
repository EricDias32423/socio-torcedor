<nav x-data="{ open: false }" class="navbar-gradient text-white shadow-xl border-b border-cyan-400">
    
    <!-- Menu Principal -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            
            <!-- Logo e Nome -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('dashboard') }}" class="flex items-center group smooth-transition">
                    <div class="bg-white p-1 rounded-lg shadow-lg group-hover:scale-105 smooth-transition">
                        <img src="/images/logo-cbf.png" alt="Logo CBF" class="h-8 w-auto">
                    </div>
                    <span class="ml-3 font-bold text-xl tracking-wide logo-text-gradient">
                        Sócio Torcedor
                    </span>
                </a>
            </div>

            <!-- Links Desktop -->
            <div class="hidden sm:flex space-x-8 items-center font-medium">
                <a href="{{ route('dashboard') }}"
                   class="relative py-2 px-4 rounded-lg smooth-transition {{ request()->routeIs('dashboard') ? 'nav-link-active' : 'nav-link-hover' }}">
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Início
                    </span>
                </a>

                <a href="{{ route('noticias.index') }}"
                   class="relative py-2 px-4 rounded-lg smooth-transition {{ request()->routeIs('noticias.*') ? 'nav-link-active' : 'nav-link-hover' }}">
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9m0 0v3m0-3V6a3 3 0 016 0v3"/>
                        </svg>
                        Notícias
                    </span>
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="relative py-2 px-4 rounded-lg smooth-transition {{ request()->routeIs('profile.*') ? 'nav-link-active' : 'nav-link-hover' }}">
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Perfil
                    </span>
                </a>
            </div>

            <!-- Menu Usuário Desktop -->
            <div class="hidden sm:flex items-center space-x-4">
                <div class="flex items-center space-x-3 user-badge rounded-full pl-4 pr-2 py-1 smooth-transition">
                    <span class="text-cyan-100 font-semibold text-sm">{{ Auth::user()->name }}</span>
                    <div class="bg-cyan-500 rounded-full p-1 shadow-md smooth-transition">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                        class="logout-button text-white font-semibold px-4 py-2 rounded-full smooth-transition flex items-center hover-lift">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Sair
                    </button>
                </form>
            </div>

            <!-- Botão Mobile -->
            <div class="sm:hidden flex items-center">
                <button @click="open = !open" 
                    class="text-white hover:text-cyan-200 focus:outline-none smooth-transition p-2 rounded-lg nav-link-hover">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" 
                              class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open}" 
                              class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden navbar-mobile-gradient text-white shadow-2xl border-t border-cyan-400">
        <div class="pt-4 pb-6 space-y-2 px-4">
            <a href="{{ route('dashboard') }}" 
               class="block py-3 px-4 rounded-lg smooth-transition {{ request()->routeIs('dashboard') ? 'nav-link-active' : 'nav-link-hover' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Início
                </div>
            </a>
            
            <a href="{{ route('noticias.index') }}" 
               class="block py-3 px-4 rounded-lg smooth-transition {{ request()->routeIs('noticias.*') ? 'nav-link-active' : 'nav-link-hover' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9m0 0v3m0-3V6a3 3 0 016 0v3"/>
                    </svg>
                    Notícias
                </div>
            </a>
            
            <a href="{{ route('profile.edit') }}" 
               class="block py-3 px-4 rounded-lg smooth-transition {{ request()->routeIs('profile.*') ? 'nav-link-active' : 'nav-link-hover' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Perfil
                </div>
            </a>

            <div class="border-t border-slate-600 mt-4 pt-4">
                <div class="flex items-center space-x-3 px-4 py-2">
                    <div class="bg-cyan-500 rounded-full p-2 shadow-md smooth-transition">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-semibold text-cyan-100">{{ Auth::user()->name }}</div>
                        <div class="text-sm text-slate-300">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-3 px-4">
                    @csrf
                    <button type="submit" 
                        class="w-full logout-button text-center py-3 rounded-lg text-white font-semibold smooth-transition flex items-center justify-center hover-lift">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Sair da Conta
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>