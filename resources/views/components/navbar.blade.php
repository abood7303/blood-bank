<header class="fixed top-0 w-full z-50 bg-white/80 dark:bg-zinc-950/80 backdrop-blur-md shadow-sm transition-all duration-300">
    <div class="flex justify-between items-center w-full px-6 py-4 max-w-7xl mx-auto rtl">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group transition-transform hover:scale-105 active:scale-95 duration-200">
                <img src="{{ asset('images/logo.png') }}" alt="نبض الحياة" class="h-12 w-auto object-contain drop-shadow-sm">
                <span class="text-2xl font-bold text-red-700 dark:text-red-500 tracking-tighter brand-font">نبض الحياة</span>
            </a>
            <nav class="hidden md:flex gap-6 items-center border-r border-zinc-200 dark:border-zinc-800 pr-6 mr-3">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-red-700 dark:text-red-400 font-bold border-b-2 border-red-700 dark:border-red-400 pb-1' : 'text-zinc-600 dark:text-zinc-400 hover:text-red-600 dark:hover:text-red-300 transition-colors' }}">الرئيسية</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-red-700 dark:text-red-400 font-bold border-b-2 border-red-700 dark:border-red-400 pb-1' : 'text-zinc-600 dark:text-zinc-400 hover:text-red-600 dark:hover:text-red-300 transition-colors' }}">عن المنصة</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-red-700 dark:text-red-400 font-bold border-b-2 border-red-700 dark:border-red-400 pb-1' : 'text-zinc-600 dark:text-zinc-400 hover:text-red-600 dark:hover:text-red-300 transition-colors' }}">تواصل معنا</a>
            </nav>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('find-donor') }}" class="hidden md:flex items-center px-5 py-2 text-red-700 dark:text-red-500 font-semibold hover:bg-zinc-50 dark:hover:bg-zinc-900 transition-all scale-95 active:scale-90">ابحث عن متبرع</a>
            <a href="{{ route('donate') }}" class="bg-gradient-to-br from-primary to-primary-container text-on-primary px-6 py-2.5 rounded-lg font-bold shadow-md hover:brightness-110 transition-all scale-95 active:scale-90 flex items-center">تبرع الآن</a>
        </div>
    </div>
</header>
