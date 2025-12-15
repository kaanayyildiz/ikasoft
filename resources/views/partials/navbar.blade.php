<nav class="bg-white/90 dark:bg-brand-black/90 backdrop-blur-md fixed w-full z-50 border-b border-slate-100 dark:border-white/10 shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <div class="flex-shrink-0 flex items-center cursor-pointer" onclick="window.scrollTo(0,0)">
                <span class="text-2xl font-bold text-slate-900 dark:text-white tracking-tighter">ika<span class="font-light">soft</span><span class="text-blue-600 dark:text-brand-neon">.</span></span>
            </div>
            <div class="hidden md:flex space-x-8 items-center">
                <a href="#services" class="text-slate-600 dark:text-brand-muted hover:text-blue-600 dark:hover:text-brand-neon transition font-medium text-sm">Hizmetler</a>
                <a href="#projects" class="text-slate-600 dark:text-brand-muted hover:text-blue-600 dark:hover:text-brand-neon transition font-medium text-sm">Projeler</a>
                <a href="#process" class="text-slate-600 dark:text-brand-muted hover:text-blue-600 dark:hover:text-brand-neon transition font-medium text-sm">Süreç</a>
                <a href="#about" class="text-slate-600 dark:text-brand-muted hover:text-blue-600 dark:hover:text-brand-neon transition font-medium text-sm">Hakkımızda</a>
                <a href="#contact" class="px-5 py-2.5 rounded-full bg-blue-600 dark:bg-brand-neon text-white dark:text-brand-black hover:bg-blue-700 dark:hover:bg-brand-neon/90 transition font-medium text-sm shadow-lg shadow-blue-600/20 dark:shadow-brand-neon/20 hover:shadow-blue-600/40 dark:hover:shadow-brand-neon/40 transform hover:-translate-y-0.5">İletişim</a>
                
                <!-- Theme Toggle Button -->
                <button id="theme-toggle" class="text-slate-500 dark:text-brand-muted hover:text-blue-600 dark:hover:text-brand-neon transition focus:outline-none">
                    <!-- Sun Icon (for dark mode) -->
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <!-- Moon Icon (for light mode) -->
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>
            </div>
            <div class="md:hidden flex items-center space-x-4">
                <!-- Mobile Theme Toggle -->
                <button id="theme-toggle-mobile" class="text-slate-500 dark:text-brand-muted hover:text-blue-600 dark:hover:text-brand-neon transition focus:outline-none">
                    <svg id="theme-toggle-light-icon-mobile" class="hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <svg id="theme-toggle-dark-icon-mobile" class="hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>
                <button id="mobile-menu-btn" class="text-slate-600 dark:text-brand-muted hover:text-blue-600 dark:hover:text-brand-neon focus:outline-none p-2">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-brand-surface border-t border-slate-100 dark:border-white/10 absolute w-full shadow-lg">
        <div class="px-4 pt-2 pb-4 space-y-1">
            <a href="#services" class="block px-3 py-3 rounded-md text-base font-medium text-slate-600 dark:text-brand-muted hover:text-blue-600 dark:hover:text-brand-neon hover:bg-slate-50 dark:hover:bg-white/5">Hizmetler</a>
            <a href="#projects" class="block px-3 py-3 rounded-md text-base font-medium text-slate-600 dark:text-brand-muted hover:text-blue-600 dark:hover:text-brand-neon hover:bg-slate-50 dark:hover:bg-white/5">Projeler</a>
            <a href="#process" class="block px-3 py-3 rounded-md text-base font-medium text-slate-600 dark:text-brand-muted hover:text-blue-600 dark:hover:text-brand-neon hover:bg-slate-50 dark:hover:bg-white/5">Süreç</a>
            <a href="#about" class="block px-3 py-3 rounded-md text-base font-medium text-slate-600 dark:text-brand-muted hover:text-blue-600 dark:hover:text-brand-neon hover:bg-slate-50 dark:hover:bg-white/5">Hakkımızda</a>
            <a href="#contact" class="block px-3 py-3 rounded-md text-base font-medium text-blue-600 dark:text-brand-neon font-semibold hover:bg-slate-50 dark:hover:bg-white/5">İletişim</a>
        </div>
    </div>
    
    <script>
        // Theme Toggle Logic
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        
        const themeToggleBtnMobile = document.getElementById('theme-toggle-mobile');
        const themeToggleDarkIconMobile = document.getElementById('theme-toggle-dark-icon-mobile');
        const themeToggleLightIconMobile = document.getElementById('theme-toggle-light-icon-mobile');

        function updateThemeIcons() {
            if (document.documentElement.classList.contains('dark')) {
                themeToggleDarkIcon.classList.add('hidden');
                themeToggleLightIcon.classList.remove('hidden');
                themeToggleDarkIconMobile.classList.add('hidden');
                themeToggleLightIconMobile.classList.remove('hidden');
            } else {
                themeToggleDarkIcon.classList.remove('hidden');
                themeToggleLightIcon.classList.add('hidden');
                themeToggleDarkIconMobile.classList.remove('hidden');
                themeToggleLightIconMobile.classList.add('hidden');
            }
        }

        // Initial icon state
        updateThemeIcons();

        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
            updateThemeIcons();
        }

        if(themeToggleBtn) themeToggleBtn.addEventListener('click', toggleTheme);
        if(themeToggleBtnMobile) themeToggleBtnMobile.addEventListener('click', toggleTheme);
    </script>
</nav>
