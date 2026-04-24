<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GrupKoordinasi;
use App\Models\RisetPotensial;
use App\Models\Audiensi;

class GrupKoordinasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $grupKoordinasi = GrupKoordinasi::with('risetPotensial')->paginate(10);
        $risetPotensials = RisetPotensial::all(); // Sesuaikan dengan model Anda

        return view('po.grupkoordinasi.main', compact('grupKoordinasi', 'risetPotensials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function add()
    {
        $risetPotensials = RisetPotensial::whereHas('audiensi', function($query) {
            $query->where('status_audiensi', 'Selesai');
        })->get();
        
        return view('po.grupkoordinasi.create', compact('risetPotensials'));
    }

    public function create()
{
    // Ambil riset potensial yang sudah memiliki audiensi
    $risetPotensials = \App\Models\RisetPotensial::whereHas('audiensi')
        ->with(['audiensi'])
        ->get();
    
    return view('po.grupkoordinasi.create', compact('risetPotensials'));
}

public function getAudiensiData($risetPotensialId)
{
    try {
        // Ambil semua audiensi untuk riset potensial ini
        $audiensiList = \App\Models\Audiensi::where('riset_potensial_id', $risetPotensialId)->get();

        $divisi_instansi = $audiensiList->pluck('divisi_instansi')->unique()->values()->all();

        $data = [
            'nama_instansi' => optional($audiensiList->first())->risetPotensial->nama_instansi ?? '',
            'jenis_instansi' => optional($audiensiList->first())->risetPotensial->jenis_instansi ?? '',
            'divisi_instansi' => $divisi_instansi,
            'tanggal_audiensi' => optional($audiensiList->first())->tanggal ?? '',
            'tempat_audiensi' => optional($audiensiList->first())->tempat_audiensi ?? '',
            'jenis_audiensi' => optional($audiensiList->first())->jenis_audiensi ?? ''
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
    }
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'riset_potensial_id' => 'required|exists:riset_potensials,id',
            'link_grup' => 'required|url',
        ]);

        // Validasi bahwa riset potensial memiliki audiensi dengan status "Selesai"
        $risetPotensial = RisetPotensial::with('audiensi')->findOrFail($request->riset_potensial_id);
        
        if (!$risetPotensial->audiensi || $risetPotensial->audiensi->status_audiensi !== 'Selesai') {
            return redirect()->back()
                ->withInput()
                ->withErrors(['riset_potensial_id' => 'Riset Potensial harus memiliki Audiensi dengan status "Selesai"']);
        }

        // Validasi tidak ada grup koordinasi yang sudah ada untuk riset potensial ini
        $existingGrup = GrupKoordinasi::where('riset_potensial_id', $request->riset_potensial_id)->where('divisi_instansi', $request->divisi_instansi)->first();

        if ($existingGrup) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['riset_potensial_id' => 'Grup Koordinasi untuk Riset Potensial ini sudah ada']);
        }

        try {
            GrupKoordinasi::create([
                'riset_potensial_id' => $request->riset_potensial_id,
                'nama_instansi' => $risetPotensial->nama_instansi,
                'jenis_instansi' => $risetPotensial->jenis_instansi,
                'divisi_instansi' => $risetPotensial->audiensi->divisi_instansi,
                'link_grup' => $request->link_grup,
            ]);

            return redirect()->route('grupkoordinasi.index')->with('success', 'Grup Koordinasi berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $grupKoordinasi = GrupKoordinasi::with(['risetPotensial', 'kontaks'])->findOrFail($id);
        $risetPotensials = RisetPotensial::all(); // Pastikan model dan data sesuai

        return view('po.grupkoordinasi.show', compact('grupKoordinasi', 'risetPotensials'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $grupKoordinasi = GrupKoordinasi::with(['risetPotensial', 'risetPotensial.audiensi'])->findOrFail($id);
        
        // Hanya ambil riset potensial yang memiliki audiensi dengan status "Selesai"
        $risetPotensials = RisetPotensial::whereHas('audiensi', function($query) {
            $query->where('status_audiensi', 'Selesai');
        })->get();
        
        return view('po.grupkoordinasi.edit', compact('grupKoordinasi', 'risetPotensials'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'riset_potensial_id' => 'required|exists:riset_potensials,id',
            'link_grup' => 'required|url',
        ]);

        $grupKoordinasi = GrupKoordinasi::findOrFail($id);

        // Validasi bahwa riset potensial memiliki audiensi dengan status "Selesai"
        $risetPotensial = RisetPotensial::with('audiensi')->findOrFail($request->riset_potensial_id);
        
        if (!$risetPotensial->audiensi || $risetPotensial->audiensi->status_audiensi !== 'Selesai') {
            return redirect()->back()
                ->withInput()
                ->withErrors(['riset_potensial_id' => 'Riset Potensial harus memiliki Audiensi dengan status "Selesai"']);
        }

        // Validasi tidak ada grup koordinasi lain yang sudah ada untuk riset potensial ini
        $existingGrup = GrupKoordinasi::where('riset_potensial_id', $request->riset_potensial_id)
            ->where('id', '!=', $id)
            ->first();
        if ($existingGrup) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['riset_potensial_id' => 'Grup Koordinasi untuk Riset Potensial ini sudah ada']);
        }

        try {
            $grupKoordinasi->update([
                'riset_potensial_id' => $request->riset_potensial_id,
                'nama_instansi' => $risetPotensial->nama_instansi,
                'jenis_instansi' => $risetPotensial->jenis_instansi,
                'divisi_instansi' => $risetPotensial->audiensi->divisi_instansi,
                'link_grup' => $request->link_grup,
            ]);

            return redirect()->route('grupkoordinasi.show', $grupKoordinasi->id)->with('success', 'Data berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Get data from Audiensi for a specific Riset Potensial
     */
    
}
