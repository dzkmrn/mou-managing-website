<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Audiensi;
use App\Models\Notifikasi;
use Carbon\Carbon;

class CheckAudiensiReminders extends Command
{
    protected $signature = 'check:audiensi-reminders';
    protected $description = 'Check upcoming Audiensi reminders';

    public function handle()
    {
        $upcomingAudiensis = Audiensi::with('user')
            ->whereBetween('tanggal', [now(), now()->addDays(3)])
            ->get();

        foreach ($upcomingAudiensis as $audiensis) {
            Notifikasi::create([
                'user_id' => $audiensis->user_id,
                'judul' => 'Reminder Audiensi',
                'deskripsi' => "Audiensi dengan {$audiensis->nama_instansi} akan dilaksanakan pada " . 
                        $audiensis->tanggal->translatedFormat('d F Y'), 
                'tipe' => 'reminder',
                'entity_id' => $audiensis->id,
                'link' => route('audiensi.show', $audiensis->id)
            ]);
        }

        $this->info('Successfully sent Audiensi reminders.');
    }
}