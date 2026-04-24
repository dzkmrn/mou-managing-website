<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notifikasi;
use App\Models\LegalitasMoupks;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    // Method untuk halaman list notifikasi
    public function index()
    {
        $notifikasis = Notifikasi::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        // Hitung jumlah MoU yang pending untuk notifikasi
        $pendingMouCount = LegalitasMoupks::where('status_mou', 'Draft Sudah Dikirim oleh Mitra')->count();

        return view('notifikasi.index', compact('notifikasis', 'pendingMouCount'));
    }

    // Method untuk API get notifikasi (digunakan di JavaScript)
    public function getNotifikasi()
    {
        $notifikasis = Notifikasi::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($notif) {
                return [
                    'id' => $notif->id,
                    'judul' => $notif->judul,
                    'pesan' => $notif->pesan,
                    'dibaca' => $notif->dibaca,
                    'link' => $notif->link,
                    'waktu' => $notif->created_at->diffForHumans()
                ];
            });
            
        // Tambahkan notifikasi MoU pending jika ada
        $pendingMouCount = LegalitasMoupks::where('status_mou', 'Draft Sudah Dikirim oleh Mitra')->count();
        
        if ($pendingMouCount > 0) {
            $mouNotif = [
                'id' => 'mou_pending',
                'judul' => 'Pengajuan MoU Pending',
                'pesan' => "Ada {$pendingMouCount} pengajuan MoU dari mitra yang sedang menunggu review",
                'dibaca' => false,
                'link' => route('legalitas_moupks.main'),
                'waktu' => 'Baru saja'
            ];
            
            $notifikasis->prepend($mouNotif);
        }

        return response()->json($notifikasis);
    }

    // Method untuk mark as read
    public function bacaNotifikasi(Request $request)
    {
        if ($request->id === 'mou_pending') {
            // Untuk notifikasi MoU pending, tidak perlu update database
            return response()->json(['success' => true]);
        }
        
        $notif = Notifikasi::find($request->id);
        if ($notif) {
            $notif->update(['dibaca' => true]);
        }
        
        return response()->json(['success' => true]);
    }
}