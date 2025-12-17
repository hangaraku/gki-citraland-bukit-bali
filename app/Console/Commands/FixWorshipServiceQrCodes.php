<?php

namespace App\Console\Commands;

use App\Models\WorshipService;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class FixWorshipServiceQrCodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'worship:fix-qr-codes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix WorshipService records that are missing qr_code';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $services = WorshipService::whereNull('qr_code')
            ->orWhere('qr_code', '')
            ->get();

        if ($services->isEmpty()) {
            $this->info('All WorshipService records already have qr_code.');
            return self::SUCCESS;
        }

        $this->info("Found {$services->count()} WorshipService records without qr_code.");

        foreach ($services as $service) {
            $service->qr_code = 'WS-' . Str::upper(Str::random(8));
            $service->save();
            $this->info("Fixed qr_code for: {$service->name} -> {$service->qr_code}");
        }

        $this->info('Done! All records have been fixed.');
        return self::SUCCESS;
    }
}
