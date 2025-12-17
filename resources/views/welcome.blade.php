<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>GKI Citraland - User Management</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-gray-900 font-sans antialiased">
        <div class="min-h-screen flex flex-col">
            <!-- Banner -->
            <div class="w-full relative">
                <img src="{{ asset('building.jpg') }}" alt="GKI Citraland Building" class="w-full h-[400px] sm:h-[500px] object-cover">
                <div class="absolute inset-0 bg-black/20"></div>
                @if (Route::has('filament.admin.auth.login'))
                    <div class="absolute top-4 right-4 sm:top-6 sm:right-6">
                        <a 
                            href="{{ route('filament.admin.auth.login') }}" 
                            class="inline-block px-6 py-3 bg-white/90 backdrop-blur-sm text-gray-900 rounded-sm hover:bg-white transition-colors text-sm font-medium shadow-lg"
                        >
                            Admin Login
                        </a>
                    </div>
                @endif
            </div>

            <!-- Main Content -->
            <main class="flex-1 max-w-4xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
                <div class="text-center space-y-8">
                    <!-- Logo -->
                    <div class="flex justify-center">
                        <img src="{{ asset('LogoOnly.png') }}" alt="GKI Citraland Logo" class="h-24 sm:h-32 w-auto">
                    </div>

                    <!-- Welcome Message -->
                    <div class="space-y-4">
                        <h1 class="text-3xl sm:text-4xl font-medium text-gray-900">
                            Welcome to GKI Citraland
                        </h1>
                        <p class="text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto">
                            Simple + Humble Church
                        </p>
                    </div>

                    <!-- Hashtags -->
                    <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 pt-4">
                        <span class="text-sm sm:text-base text-gray-500 font-medium">#SAHABATALLAH</span>
                        <span class="text-sm sm:text-base text-gray-500 font-medium">#SAHABATSESAMA</span>
                        <span class="text-sm sm:text-base text-gray-500 font-medium">#SAHABAT LINGKUNGAN</span>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="w-full py-6 px-4 sm:px-6 lg:px-8 border-t border-gray-200 mt-auto">
                <div class="max-w-7xl mx-auto text-center text-sm text-gray-500">
                    <p>&copy; {{ date('Y') }} GKI Citraland. All rights reserved.</p>
                </div>
            </footer>
        </div>
    </body>
</html>
