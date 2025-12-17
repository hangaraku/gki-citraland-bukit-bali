<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Error Kehadiran - GKI Citraland</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-gray-900 font-sans antialiased">
        <div class="min-h-screen flex flex-col">
            <!-- Banner -->
            <div class="w-full relative">
                <img src="{{ asset('building.jpg') }}" alt="GKI Citraland Building" class="w-full h-[300px] sm:h-[400px] object-cover">
                <div class="absolute inset-0 bg-black/20"></div>
            </div>

            <!-- Main Content -->
            <main class="flex-1 max-w-4xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
                <div class="flex items-center justify-center min-h-96">
                    <div class="text-center space-y-8 max-w-lg">
                        <!-- Logo -->
                        <div class="flex justify-center">
                            <img src="{{ asset('LogoOnly.png') }}" alt="GKI Citraland Logo" class="h-20 sm:h-24 w-auto">
                        </div>

                        <!-- Error Message -->
                        <div class="space-y-6">
                            <!-- Error Icon -->
                            <div class="flex justify-center">
                                <div class="relative">
                                    <div class="absolute inset-0 bg-red-100 rounded-full animate-pulse"></div>
                                    <svg class="w-20 h-20 text-red-600 relative" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Error Text -->
                            <div class="space-y-3">
                                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900">
                                    {{ $title ?? 'Kehadiran Sudah Tercatat' }}
                                </h1>
                                <p class="text-base sm:text-lg text-gray-600">
                                    {{ $message ?? 'Kehadiran Anda untuk sesi ibadah ini telah tercatat sebelumnya. Anda tidak dapat mencatat kehadiran dua kali untuk sesi yang sama.' }}
                                </p>
                            </div>

                            <!-- Info Box -->
                            @if($congregation && $session)
                                <div class="bg-linear-to-br from-red-50 to-orange-50 rounded-xl p-6 border border-red-200 shadow-sm">
                                    <p class="text-sm text-gray-600 mb-3">Detail Kehadiran Sebelumnya:</p>
                                    <div class="space-y-2 text-left text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Nama:</span>
                                            <span class="font-semibold text-gray-900">{{ $congregation->id_card_name ?? $congregation->birth_certificate_name ?? $congregation->name }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Tanggal:</span>
                                            <span class="font-semibold text-gray-900">{{ $session->date->locale('id')->translatedFormat('d F Y') }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Waktu:</span>
                                            <span class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($session->time)->format('H:i') }} WIB</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>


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

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const main = document.querySelector('main');
                if (main) {
                    main.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        </script>
    </body>
</html>
