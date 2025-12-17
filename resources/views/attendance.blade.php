<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Catat Kehadiran - GKI Citraland</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .select2-container--default .select2-selection--single { border: 1px solid #e5e7eb; border-radius: 0.5rem; height: 42px; }
            .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 42px; }
            .select2-container--open .select2-selection--single { border-color: #3b82f6; }
            .select2-results__option { padding: 8px 12px; }
            .select2-results__option--highlighted { background-color: #3b82f6; }
        </style>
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

                    <!-- Header -->
                    <div class="space-y-2">
                        <h1 class="text-2xl sm:text-3xl font-semibold text-gray-900">
                            Catat Kehadiran
                        </h1>
                        <p class="text-base text-gray-600">
                            {{ $worshipService->name }}
                        </p>
                    </div>

                    <!-- Form Container -->
                    <div class="max-w-lg mx-auto w-full">
                        <!-- Nearest Session Info -->
                        @if($nearestSession)
                            <div class="bg-linear-to-br from-blue-50 to-indigo-50 rounded-xl p-6 mb-8 border border-blue-100 shadow-sm">
                                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                                    Sesi Ibadah Terdekat
                                </h2>
                                <div class="space-y-3 text-left text-sm">
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-gray-700">{{ $nearestSession->date->locale('id')->translatedFormat('l, d F Y') }}</span>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="text-gray-700">{{ \Carbon\Carbon::parse($nearestSession->time)->format('H:i') }} WIB</span>
                                    </div>
                                    @if($nearestSession->location)
                                        <div class="flex items-center space-x-3">
                                            <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span class="text-gray-700">{{ $nearestSession->location }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Attendance Form -->
                            <form id="attendance-form" method="POST" action="{{ route('worship.scan.attend', ['qr_code' => $worshipService->qr_code]) }}" class="space-y-6">
                                {{ csrf_field() }}
                                <input type="hidden" name="worship_session_id" value="{{ $nearestSession->id }}">

                                <!-- Success/Error Messages -->
                                @if(session('success'))
                                    <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-lg flex items-start space-x-3">
                                        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                                    </div>
                                @endif
                                @if(session('error'))
                                    <div class="p-4 bg-red-50 border border-red-200 rounded-lg flex items-start space-x-3">
                                        <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                        </svg>
                                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                                    </div>
                                @endif

                                <!-- Member Type Selection -->
                                <div id="member-type-selection" class="space-y-4">
                                    <label class="block text-sm font-semibold text-gray-900">
                                        Jenis Kehadiran
                                    </label>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <button type="button" id="warga-jemaat-btn" class="w-full px-6 py-4 bg-yellow-500 text-white font-semibold rounded-lg shadow-md hover:bg-yellow-600 transition-all duration-200">
                                            <div class="flex items-center justify-center space-x-2">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                                </svg>
                                                <span>Warga Jemaat</span>
                                            </div>
                                        </button>
                                        <button type="button" id="simpatisan-btn" class="w-full px-6 py-4 bg-gray-500 text-white font-semibold rounded-lg shadow-md hover:bg-gray-600 transition-all duration-200">
                                            <div class="flex items-center justify-center space-x-2">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 2L3 7v11a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V7l-7-5z" clip-rule="evenodd" />
                                                </svg>
                                                <span>Simpatisan</span>
                                            </div>
                                        </button>
                                    </div>
                                </div>

                                <!-- Hidden input for member type -->
                                <input type="hidden" name="member_type" id="member_type" value="">

                                <!-- Warga Jemaat Form -->
                                <div id="warga-jemaat-form" class="space-y-3 hidden">
                                    <label for="congregation_select" class="block text-sm font-semibold text-gray-900">
                                        Pilih Nama Jemaat
                                    </label>
                                    <select id="congregation_select" name="congregation_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Cari nama atau KTP...">
                                        {{-- options loaded via AJAX --}}
                                    </select>
                                    @error('congregation_id')
                                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Simpatisan Form -->
                                <div id="simpatisan-form" class="space-y-3 hidden">
                                    <div>
                                        <label for="simpatisan_name" class="block text-sm font-semibold text-gray-900">
                                            Nama Lengkap
                                        </label>
                                        <input type="text" id="simpatisan_name" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Masukkan nama lengkap">
                                        @error('name')
                                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="simpatisan_phone" class="block text-sm font-semibold text-gray-900">
                                            Nomor Telepon
                                        </label>
                                        <input type="tel" id="simpatisan_phone" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Masukkan nomor telepon">
                                        @error('phone')
                                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" id="submit-btn" class="w-full px-6 py-3 bg-linear-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-lg shadow-md hover:shadow-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                    Catat Kehadiran
                                </button>

                                <!-- Back Button -->
                                <a href="{{ route('worship.scan', ['qr_code' => $worshipService->qr_code]) }}" class="w-full px-6 py-3 bg-gray-200 text-gray-900 font-semibold rounded-lg shadow-sm hover:bg-gray-300 transition-all duration-200 text-center block">
                                    Kembali
                                </a>
                            </form>
                        @else
                            <div class="bg-yellow-50 rounded-xl p-6 sm:p-8 border border-yellow-200 shadow-sm">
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
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(function () {
                var qr = '{{ $worshipService->qr_code }}';
                $('#congregation_select').select2({
                    theme: 'classic',
                    placeholder: 'Cari nama atau KTP',
                    allowClear: true,
                    ajax: {
                        url: '/scan/' + qr + '/search-congregations',
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return { q: params.term };
                        },
                        processResults: function (data) {
                            return { results: data.results };
                        },
                        cache: true
                    },
                    minimumInputLength: 1
                });

                // Ensure forms are hidden initially
                $('#warga-jemaat-form').addClass('hidden');
                $('#simpatisan-form').addClass('hidden');

                // Handle member type button clicks
                $('#warga-jemaat-btn').on('click', function() {
                    $('#member-type-selection').addClass('hidden');
                    $('#warga-jemaat-form').removeClass('hidden');
                    $('#simpatisan-form').addClass('hidden');
                    $('#member_type').val('warga_jemaat');
                    $('#congregation_select').prop('required', true);
                    $('#simpatisan_name').prop('required', false);
                    $('#simpatisan_phone').prop('required', false);
                });

                $('#simpatisan-btn').on('click', function() {
                    $('#member-type-selection').addClass('hidden');
                    $('#warga-jemaat-form').addClass('hidden');
                    $('#simpatisan-form').removeClass('hidden');
                    $('#member_type').val('simpatisan');
                    $('#congregation_select').prop('required', false);
                    $('#simpatisan_name').prop('required', true);
                    $('#simpatisan_phone').prop('required', true);
                });

                $('#attendance-form').on('submit', function () {
                    $('#submit-btn').prop('disabled', true).text('Mencatat...');
                });
            });
        </script>
    </body>
</html>
