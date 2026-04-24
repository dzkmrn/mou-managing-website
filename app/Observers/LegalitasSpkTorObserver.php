<?php

namespace App\Observers;

use App\Models\LegalitasSpktor;
use App\Models\Notifikasi;
use Carbon\Carbon;

class LegalitasSpkTorObserver
{
    public function updating(LegalitasSpktor $legalitas)
    {
        if ($legalitas->isDirty('tanggal_berakhir')) {
            $expiryDate = Carbon::parse($legalitas->tanggal_berakhir);
            
            if ($expiryDate->diffInDays(now()) <= 30) {
                $message = "Dokumen SPK/Tor {$legalitas->nomor_dokumen} akan berakhir dalam 30 hari";
                $this->createNotification($legalitas, $message, 'legalitas');
            }
        }

        if ($legalitas->isDirty('dokumen_path')) {
            $message = "Dokumen SPK/Tor {$legalitas->nomor_dokumen} telah diunggah";
            $this->createNotification($legalitas, $message, 'legalitas');
        }
    }

    private function createNotification($legalitas, $message, $type)
    {
        Notifikasi::create([
            'user_id' => auth()->id(),
            'judul' => 'Notifikasi Legalitas',
            'pesan' => $message,
            'tipe' => $type,
            'entity_id' => $legalitas->id,
            'dibaca' => false,
            'link' => route('legalitas_spktor.show', $legalitas->id)
        ]);
    }
}
