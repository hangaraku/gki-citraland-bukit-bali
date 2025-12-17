<x-filament-panels::page>
    @push('scripts')
        <script src="https://cdn.tailwindcss.com"></script>
    @endpush

    <div class="space-y-8">
        <!-- Table 1: Continuous Absence (4+ weeks) -->
        <div>
            <h2 class="text-xl font-semibold mb-2 text-gray-900">Jemaat dengan Ketidakhadiran Berkelanjutan (4+ Minggu)</h2>
            <p class="text-sm text-gray-600 mb-4">Jemaat yang tidak hadir di semua tipe ibadah selama 4 minggu terakhir</p>
            
            @php
                $continuousAbsence = $this->getContinuousAbsenceCongregations();
            @endphp

            @if($continuousAbsence->isEmpty())
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 text-center">
                    <p class="text-gray-500">Tidak ada jemaat dengan ketidakhadiran berkelanjutan 4+ minggu.</p>
                </div>
            @else
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Minggu Tidak Hadir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($continuousAbsence as $congregation)
                                    @php
                                        $phoneNumber = $congregation->phone_number;
                                        $phoneDigits = $phoneNumber ? preg_replace('/[^0-9]/', '', $phoneNumber) : null;
                                        
                                        // Format nomor untuk WhatsApp (pastikan ada kode negara 62)
                                        if ($phoneDigits) {
                                            // Jika nomor dimulai dengan 0, ganti dengan 62
                                            if (str_starts_with($phoneDigits, '0')) {
                                                $phoneDigits = '62' . substr($phoneDigits, 1);
                                            }
                                            // Jika nomor tidak dimulai dengan 62, tambahkan 62
                                            elseif (!str_starts_with($phoneDigits, '62')) {
                                                $phoneDigits = '62' . $phoneDigits;
                                            }
                                        }
                                        
                                        $hasPhone = !empty($phoneDigits);
                                        $waUrl = $hasPhone ? 'https://wa.me/' . $phoneDigits : '#';
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $congregation->id_card_name ?: ($congregation->birth_certificate_name ?: '-') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                {{ $congregation->weeks_absent }} minggu
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a 
                                                href="{{ $waUrl }}" 
                                                target="_blank"
                                                class="inline-flex items-center px-3 py-1.5 rounded-md text-sm font-medium transition-colors {{ $hasPhone ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-400 cursor-not-allowed' }}"
                                                @if(!$hasPhone) onclick="return false;" @endif
                                                title="{{ $hasPhone ? 'Kirim Reminder WhatsApp' : 'Nomor tidak tersedia' }}"
                                            >
                                                <svg class="w-5 h-5 mr-1.5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                                </svg>
                                                Kirim Reminder
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <!-- Table 2: Potential Absence (2-3 weeks) -->
        <div>
            <h2 class="text-xl font-semibold mb-2 text-gray-900">Jemaat Berpotensi Tidak Hadir Berkelanjutan (2-3 Minggu)</h2>
            <p class="text-sm text-gray-600 mb-4">Jemaat yang tidak hadir di semua tipe ibadah selama 2-3 minggu terakhir</p>
            
            @php
                $potentialAbsence = $this->getPotentialAbsenceCongregations();
            @endphp

            @if($potentialAbsence->isEmpty())
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 text-center">
                    <p class="text-gray-500">Tidak ada jemaat yang berpotensi tidak hadir berkelanjutan.</p>
                </div>
            @else
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Minggu Tidak Hadir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($potentialAbsence as $congregation)
                                    @php
                                        $phoneNumber = $congregation->phone_number;
                                        $phoneDigits = $phoneNumber ? preg_replace('/[^0-9]/', '', $phoneNumber) : null;
                                        
                                        // Format nomor untuk WhatsApp (pastikan ada kode negara 62)
                                        if ($phoneDigits) {
                                            // Jika nomor dimulai dengan 0, ganti dengan 62
                                            if (str_starts_with($phoneDigits, '0')) {
                                                $phoneDigits = '62' . substr($phoneDigits, 1);
                                            }
                                            // Jika nomor tidak dimulai dengan 62, tambahkan 62
                                            elseif (!str_starts_with($phoneDigits, '62')) {
                                                $phoneDigits = '62' . $phoneDigits;
                                            }
                                        }
                                        
                                        $hasPhone = !empty($phoneDigits);
                                        $waUrl = $hasPhone ? 'https://wa.me/' . $phoneDigits : '#';
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $congregation->id_card_name ?: ($congregation->birth_certificate_name ?: '-') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                {{ $congregation->weeks_absent }} minggu
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a 
                                                href="{{ $waUrl }}" 
                                                target="_blank"
                                                class="inline-flex items-center px-3 py-1.5 rounded-md text-sm font-medium transition-colors {{ $hasPhone ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-400 cursor-not-allowed' }}"
                                                @if(!$hasPhone) onclick="return false;" @endif
                                                title="{{ $hasPhone ? 'Kirim Reminder WhatsApp' : 'Nomor tidak tersedia' }}"
                                            >
                                                <svg class="w-5 h-5 mr-1.5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                                </svg>
                                                Kirim Reminder
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
