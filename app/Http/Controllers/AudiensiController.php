<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audiensi;
use App\Models\RisetPotensial;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AudiensiController extends Controller
{
    public function index()
    {
        $audiensi = Audiensi::with('risetPotensial')->paginate(10);
        return view('po.audiensi.main', compact('audiensi'));
    }

    public function create()
    {
        // Menggunakan method helper untuk mendapatkan Riset Potensial yang tersedia untuk Audiensi
        $risetPotensials = RisetPotensial::where('status_kontrak', '!=', 'Tidak berlanjut')->get();
    
        return view('po.audiensi.create', compact('risetPotensials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'riset_potensial_id' => 'required|exists:riset_potensials,id',
            'divisi_instansi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'jenis_audiensi' => 'required|in:Online,Offline',
            'status_audiensi' => 'required|in:Belum audiensi,Re-audiensi,Selesai',
            'tempat_audiensi' => 'nullable|string|max:255',
            'link_dokumentasi' => 'nullable|url|max:255',
            'catatan_tambahan' => 'nullable|string',
        ]);

        // Validasi tambahan untuk memastikan flow yang benar
        $risetPotensial = RisetPotensial::find($request->riset_potensial_id);
        if (!$risetPotensial) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['riset_potensial_id' => 'Riset Potensial tidak ditemukan']);
        }

        if ($risetPotensial->status_kontrak !== 'dikontak') {
            return redirect()->back()
                ->withInput()
                ->withErrors(['riset_potensial_id' => 'Audiensi hanya dapat dibuat untuk Riset Potensial dengan status "dikontak"']);
        }



        try {
        Audiensi::create([
            'user_id' => Auth::id(), 
            'riset_potensial_id' => $request->riset_potensial_id,
            'divisi_instansi' => $request->divisi_instansi,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'jenis_audiensi' => $request->jenis_audiensi,
            'status_audiensi' => $request->status_audiensi,
            'tempat_audiensi' => $request->tempat_audiensi,
            'link_dokumentasi' => $request->link_dokumentasi,
            'catatan_tambahan' => $request->catatan_tambahan,   
        ]);
    
        return redirect()->route('audiensi.index')->with('success', 'Audiensi berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $audiensi = Audiensi::with(['grupKoordinasi.risetPotensial'])
                        ->findOrFail($id);
        // $audiensi = Audiensi::with('risetPotensial')->findOrFail($id);
        return view('po.audiensi.show', compact('audiensi'));
    }

    public function edit($id)
    {
        $audiensi = Audiensi::with('risetPotensial')->findOrFail($id);
        // Menggunakan method helper untuk mendapatkan Riset Potensial yang tersedia untuk Audiensi
        $risetPotensials = RisetPotensial::getAvailableForAudiensi();
            
        return view('po.audiensi.edit', compact('audiensi', 'risetPotensials'));
    }
    
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'riset_potensial_id' => 'required|exists:riset_potensials,id',
            'divisi_instansi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'jenis_audiensi' => 'required|in:Online,Offline',
            'status_audiensi' => 'required|in:Belum audiensi,Re-audiensi,Selesai',
            'tempat_audiensi' => 'nullable|string|max:255',
            'link_dokumentasi' => 'nullable|url|max:255',
            'catatan_tambahan' => 'nullable|string',
        ]);

        $validatedData['user_id'] = Auth::id();
    
        $audiensi = Audiensi::findOrFail($id);
        $audiensi->update($validatedData);
        
        return redirect()->route('audiensi.index')->with('success', 'Audiensi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $audiensi = Audiensi::findOrFail($id);
        $audiensi->delete();
        
        return redirect()->route('audiensi.index')->with('success', 'Audiensi berhasil dihapus.');
    }

    public function getDivisiInstansi($risetPotensialId)
    {
        $risetPotensial = RisetPotensial::find($risetPotensialId);

        if (!$risetPotensial) {
            return response()->json(['message' => 'Riset Potensial tidak ditemukan.'], 404);
        }

        // Mengembalikan data dari riset potensial
        return response()->json([
            'nama_instansi' => $risetPotensial->nama_instansi,
            'jenis_instansi' => $risetPotensial->jenis_instansi,
            'program_lsd' => $risetPotensial->program_lsd,
            'region' => $risetPotensial->region,
            'status_kontrak' => $risetPotensial->status_kontrak
        ]);
    }

    public function getRisetPotensialData($id)
    {
        try {
            $risetPotensial = RisetPotensial::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'program_lsd' => $risetPotensial->program_lsd,
                'region' => $risetPotensial->region,
                'kebutuhan' => $risetPotensial->kebutuhan,
                'status_kontrak' => $risetPotensial->status_kontrak,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }
}
