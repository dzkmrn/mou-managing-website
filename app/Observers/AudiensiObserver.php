<?php

namespace App\Observers;

use App\Models\Audiensi;
use App\Models\Notifikasi;

class AudiensiObserver
{
    public function created(Audiensi $audiensis)
    {
        $instansiName = $audiensis->risetPotensial ? $audiensis->risetPotensial->nama_instansi : 'Unknown Instansi';
        $message = "Audiensi baru dengan {$instansiName} telah dibuat";
        $this->createNotification($audiensis, $message, 'audiensis');
    }

    public function updated(Audiensi $audiensis)
    {
        if ($audiensis->isDirty('status_audiensi')) {
            $instansiName = $audiensis->risetPotensial ? $audiensis->risetPotensial->nama_instansi : 'Unknown Instansi';
            $message = "Status Audiensi {$instansiName} berubah menjadi {$audiensis->status_audiensi}";
            $this->createNotification($audiensis, $message, 'audiensis');
        }
    }

    private function createNotification(Audiensi $audiensis, $message, $type)
    {
        Notifikasi::create([
            'user_id' => auth()->id(),
            'judul' => 'Notifikasi Audiensi',
            'pesan' => $message,
            'tipe' => $type,
            'entity_id' => $audiensis->id,
            'dibaca' => false,
            'link' => route('audiensi.show', $audiensis->id)
        ]);
    }
}
