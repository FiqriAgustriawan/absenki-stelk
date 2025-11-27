<?php

namespace App\Console\Commands;

use App\Models\QrCode;
use Illuminate\Console\Command;

class CleanExpiredQrCodes extends Command
{
    protected $signature = 'qrcodes:clean';
    protected $description = 'Clean expired QR codes from the database';

    public function handle()
    {
        $this->info('Cleaning expired QR codes...');
        
        $count = QrCode::where('expires_at', '<', now())->delete();
        
        $this->info("Deleted {$count} expired QR codes.");
        
        return Command::SUCCESS;
    }
}