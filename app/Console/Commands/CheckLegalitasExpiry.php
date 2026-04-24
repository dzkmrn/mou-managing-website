<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LegalitasSpktor;
use App\Models\Notifikasi;
use Carbon\Carbon;

class CheckLegalitasExpiry extends Command
{
    protected $signature = 'check:legalitas-expiry';
    protected $description = 'Check expiring Legalitas documents';

    public function handle()
    {
        $expiringLegalitas = LegalitasSpktor::whereBetween('jatuh_tempo', [now(), now()->addDays(30)])
            ->get();

        foreach ($expiringLegalitas as $legalitas) {
            // Tentukan route berdasarkan keberadaan nama_instansi
            $routeName = !empty($legalitas->nama_instansi) 
                ? 'legalitas_spktor.show_instansi' 
                : 'legalitas_spktor.show_pribadi';

            Notifikasi::create([
                'user_id' => $legalitas->user_id,
                'judul' => 'Expiry Reminder',
                'pesan' => "Dokumen SPK/Tor {$legalitas->nomor_dokumen} akan berakhir pada " . 
                            Carbon::parse($legalitas->jatuh_tempo)->format('d M Y'),
                'tipe' => 'expiry',
                'entity_id' => $legalitas->id,
                'link' => route($routeName, $legalitas->id)
            ]);
        }

        $this->info('Successfully checked Legalitas expiry.');
    }
}