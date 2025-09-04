
    
@props([
    'brand' => 'Daycare Jagad Solution',
    'logo' => asset('images/logo_daycare.png'),
])

<nav id="site-header" x-data="{ open:false }" class="bg-white shadow-lg sticky top-0 z-50 w-full">
    <div class="max-w-7xl mx-auto px-4 py-3">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <img src="{{ $logo }}" alt="{{ $brand }} Logo" class="w-16 h-12 object-contain">
                <span class="ml-2 text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    {{ $brand }}
                </span>
            </div>

            <!-- Main Menu -->
            <div class="flex items-center space-x-6 md:space-x-8">
                <a href="#home" class="text-gray-700 hover:text-blue-600 font-medium transition duration-300 flex items-center space-x-1">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="#about" class="text-gray-700 hover:text-blue-600 font-medium transition duration-300 flex items-center space-x-1">
                    <i class="fas fa-info-circle"></i>
                    <span>About</span>
                </a>
                <a href="#services" class="text-gray-700 hover:text-blue-600 font-medium transition duration-300 flex items-center space-x-1">
                    <i class="fas fa-star"></i>
                    <span>Services</span>
                </a>
                <a href="#contact" class="text-gray-700 hover:text-blue-600 font-medium transition duration-300 flex items-center space-x-1">
                    <i class="fas fa-phone"></i>
                    <span>Contact</span>
                </a>
                <a href="{{ route('login') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-2 rounded-full hover:shadow-lg transition duration-300 transform hover:scale-102">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
            </div>
        </div>
    </div>
</nav>

