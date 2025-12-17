<div class="flex flex-col items-center justify-center p-6">
    <div class="mb-4">
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Kode QR untuk scan kehadiran:</p>
        <p class="text-lg font-mono font-semibold text-center">{{ $qrCode }}</p>
    </div>
    <div class="bg-white p-4 rounded-lg border border-gray-200">
        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(250)->generate($qrCode) !!}
    </div>
    <p class="text-xs text-gray-500 dark:text-gray-400 mt-4 text-center">
        Scan QR code ini untuk mencatat kehadiran ibadah
    </p>
</div>

