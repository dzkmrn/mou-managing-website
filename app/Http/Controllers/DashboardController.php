<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LegalitasMoupks;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk PO (Admin)
     */
    public function po()
    {
        // Hitung jumlah MoU yang pending untuk notifikasi
        $pendingMouCount = LegalitasMoupks::where('status_mou', 'Draft Sudah Dikirim oleh Mitra')->count();
        
        return view('po.dashboard.main', compact('pendingMouCount'));
    }
}
