<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Scan QR Code - GKI Citraland</title>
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
                <div class="text-center space-y-8">
                    <!-- Logo -->
                    <div class="flex justify-center">
                        <img src="{{ asset('LogoOnly.png') }}" alt="GKI Citraland Logo" class="h-20 sm:h-24 w-auto">
                    </div>

                    <!-- Worship Service Info -->
                    <div class="space-y-4">
                        <h1 class="text-2xl sm:text-3xl font-medium text-gray-900">
                            {{ $worshipService->name }}
                        </h1>
                        @if($worshipService->description)
                            <p class="text-base sm:text-lg text-gray-600 max-w-2xl mx-auto">
                                {{ $worshipService->description }}
                            </p>
                        @endif
                    </div>

                    <!-- QR Code -->
                    <div class="flex flex-col items-center space-y-4 pt-4">
                        <div class="bg-white p-6 rounded-lg border-2 border-gray-200 shadow-sm">
{!! QrCode::size(250)->generate(
    url('/scan/' . $worshipService->qr_code . '/attendance')
) !!}

                        </div>
                        <p class="text-sm text-gray-500 font-mono">
                            {{ $worshipService->qr_code }}
                        </p>
                    </div>

                    <!-- Nearest Session Info -->
                    @if($nearestSession)
                        <div class="bg-linear-to-br from-blue-50 to-indigo-50 rounded-xl p-6 sm:p-8 max-w-lg mx-auto border border-blue-100 shadow-sm">
                            <h2 class="text-lg sm:text-xl font-semibold text-gray-900 mb-6">
                                Sesi Ibadah Terdekat
                            </h2>
                            <div class="space-y-4 text-left">
                                <div class="flex items-center space-x-4 pb-3 border-b border-blue-100">
                                    <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <div class="flex-1">
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</p>
                                        <p class="text-base font-semibold text-gray-900 mt-1">
                                            {{ $nearestSession->date->locale('id')->translatedFormat('l, d F Y') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4 pb-3 border-b border-blue-100">
                                    <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div class="flex-1">
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Waktu</p>
                                        <p class="text-base font-semibold text-gray-900 mt-1">
                                            {{ \Carbon\Carbon::parse($nearestSession->time)->format('H:i') }} WIB
                                        </p>
                                    </div>
                                </div>
                                @if($nearestSession->location)
                                    <div class="flex items-center space-x-4 pb-3 border-b border-blue-100">
                                        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <div class="flex-1">
                                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Lokasi</p>
                                            <p class="text-base font-semibold text-gray-900 mt-1">
                                                {{ $nearestSession->location }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                                <div class="flex items-center space-x-4 pt-2">
                                    <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6 20a9 9 0 0118 0" />
                                    </svg>
                                    <div class="flex-1">
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Kehadiran</p>
                                        <p class="text-base font-semibold text-gray-900 mt-1">
                                            {{ $nearestSession->attendance_count }} orang
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation Button -->
                        <div class="mt-8 flex flex-col gap-3 max-w-lg mx-auto w-full">
                            <a href="{{ route('worship.attendance', ['qr_code' => $worshipService->qr_code]) }}" class="w-full px-6 py-3 bg-linear-to-r from-green-600 to-emerald-600 text-white font-semibold rounded-lg shadow-md hover:shadow-lg hover:from-green-700 hover:to-emerald-700 transition-all duration-200 text-center">
                                Pergi ke Form
                            </a>
                        </div>
                    @else
                        <div class="bg-yellow-50 rounded-xl p-6 sm:p-8 max-w-lg mx-auto border border-yellow-200 shadow-sm">
                            <div class="flex items-center space-x-4">
                                <svg class="w-8 h-8 text-yellow-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 4v2M6 9v12a2 2 0 002 2h8a2 2 0 002-2V9m-6-4a2 2 0 00-2 2v4a2 2 0 002 2h4a2 2 0 002-2V7a2 2 0 00-2-2h-4z" />
                                </svg>
                                <div>
                                    <p class="text-base font-semibold text-yellow-900">
                                        Belum ada sesi ibadah yang dijadwalkan
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Instruction -->
                    <div class="pt-4">
                        <p class="text-sm text-gray-500">
                            Scan QR code ini untuk mencatat kehadiran ibadah
                        </p>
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

