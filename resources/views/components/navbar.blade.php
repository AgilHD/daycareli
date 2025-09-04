
    
@props([
    'brand' => config('app.name', 'Daycare Liyana'),
    'logo' => asset('logo_daycare.png'),
])

<nav id="site-header" x-data="{ open:false }" class="fixed inset-x-0 top-0 z-50 bg-white/70 backdrop-blur supports-[backdrop-filter]:backdrop-blur border-b border-white/20 w-full transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            {{-- Left: Logo --}}
            <a href="#home" class="flex items-center gap-2">
                <img src="{{ $logo }}" alt="Logo" class="h-6 md:h-8 w-auto object-contain" />
                <span class="font-semibold text-lg md:text-xl leading-none">{{ $brand }}</span>
            </a>

            {{-- Main menu: always visible --}}
            <div class="flex items-center gap-6 md:gap-8 text-sm md:text-base">
                @php
                    $link = 'text-gray-600 hover:text-indigo-600';
                    $active = 'text-indigo-600 font-semibold';
                @endphp

                <a href="#home" class="{{ $link }}">Home</a>
                <a href="#about" class="{{ $link }}">About</a>
                <a href="#services" class="{{ $link }}">Services</a>
                <a href="#contact" class="{{ $link }}">Contact</a>
            </div>

            {{-- Right (opsional): tombol login / dashboard --}}
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm text-gray-600 hover:text-indigo-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-indigo-600">Login</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2 text-white text-sm font-semibold hover:bg-indigo-700">Register</a>
                @endauth
            </div>

            {{-- Hamburger (mobile) --}}
            <button @click="open = !open" class="md:hidden inline-flex items-center p-2 rounded hover:bg-gray-100" aria-label="Toggle navigation">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu (only auth controls) --}}
    <div x-show="open" x-transition class="md:hidden border-t">
        <div class="px-4 py-3 space-y-2">
            @auth
                <a href="{{ url('/dashboard') }}" class="block text-gray-700">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="block text-gray-700">Login</a>
                <a href="{{ route('register') }}" class="mt-2 inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2 text-white text-sm font-semibold hover:bg-indigo-700">Register</a>
            @endauth
        </div>
    </div>
</nav>

