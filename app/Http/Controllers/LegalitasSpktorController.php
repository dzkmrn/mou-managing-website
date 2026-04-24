<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLegalitasSpktorRequest;
use App\Http\Requests\UpdateLegalitasSpktorRequest;
use Illuminate\Http\Request;
use App\Models\LegalitasSpktor;
use Illuminate\Support\Facades\DB;
use App\Models\GrupKoordinasi;
use App\Models\PenomoranSurat;
use App\Models\RisetPotensial;
use App\Models\LegalitasMoupks;

class LegalitasSpktorController extends Controller
{
    public function index()
    {
        $legalitas = LegalitasSpkTor::with('risetPotensial')->paginate(10);
        $risetPotensials = RisetPotensial::all(); // Pastikan model dan relasi sudah benar

        return view('po.legalitas_spktor.main', compact('legalitas', 'risetPotensials'));
    }

    public function create()
    
    {
        // Menggunakan method helper untuk mendapatkan Riset Potensial yang tersedia untuk MoU
        $risetPotensials = RisetPotensial::getAvailableForMou();
        $grupKoordinasis = GrupKoordinasi::with('risetPotensial')->get();
        $divisi_instansi = GrupKoordinasi::pluck('divisi_instansi')->unique();
        
        
        return view('po.legalitas_spktor.create', [
            'risetPotensials' => $risetPotensials,
            'grupKoordinasis' => $grupKoordinasis,
            'divisi_instansi' => $divisi_instansi,
            'nomor_surat_options' => PenomoranSurat::pluck('nomor_surat', 'id')
        ]);
    }

    public function createPribadi()
    {
        $risetPotensials = RisetPotensial::all(); // For SPK/TOR pribadi, no MoU prerequisite needed here yet
        $divisi_instansi = GrupKoordinasi::pluck('divisi_instansi')->unique();

        return view('po.legalitas_spktor.create_pribadi', [
            'risetPotensials' => $risetPotensials,
            'divisi_instansi' => $divisi_instansi,
            'nomor_surat_options' => PenomoranSurat::pluck('nomor_surat', 'id')
        ]);
    }

    public function createInstansi()
    {
        // Menggunakan method helper untuk mendapatkan Riset Potensial yang tersedia untuk MoU
        $risetPotensialsMoU = RisetPotensial::getAvailableForMou();
        
        // Hanya mengambil Riset Potensial yang memiliki audiensi dengan status 'Selesai'
        $risetPotensialsAll = RisetPotensial::whereHas('audiensi', function($query) {
            $query->where('status_audiensi', 'Selesai');
        })->with('audiensi')->get();

        $divisi_instansi = GrupKoordinasi::pluck('divisi_instansi')->unique();

        return view('po.legalitas_spktor.create_instansi', [
            'risetPotensialsMoU' => $risetPotensialsMoU, // For PKS selection
            'risetPotensialsAll' => $risetPotensialsAll, // For MoU selection
            'divisi_instansi' => $divisi_instansi,
            'nomor_surat_options' => PenomoranSurat::pluck('nomor_surat', 'id')
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'riset_potensial_id' => 'required|exists:riset_potensials,id',
            'jenis_legalitas' => 'required|string',
            'program_kerjasama' => 'required|string|in:LEAD,HOL,CLP,BCF',
            'program_kerjasama.*' => 'in:LEAD,HOL,CLP,BCF',
            'detail_kerjasama' => 'required|string',
            'status_spktor' => 'required|string',
            'nomor_surat_mitra' => 'required|string',
            'nama_pihak_bcf' => 'required|string',
            'nama_pihak_mitra' => 'required|string',
            'tanggal_ttd' => 'required|date',
            'jangka_waktu' => 'required|integer',
            'jatuh_tempo' => 'required|date',
            'link_file_spktor' => 'nullable|url',
            'jenis_pemilik' => 'required|in:instansi,pribadi',
        ];

        if ($request->input('jenis_pemilik') === 'instansi') {
            $rules['nomor_surat_bcf'] = 'required|string';
        } else {
            $rules['nomor_surat_bcf'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        // Validasi bahwa riset potensial memiliki audiensi dengan status "Selesai"
        $risetPotensial = RisetPotensial::with('audiensi')->findOrFail($validated['riset_potensial_id']);
        
        if (!$risetPotensial->audiensi || $risetPotensial->audiensi->status_audiensi !== 'Selesai') {
            return redirect()->back()
                ->withInput()
                ->withErrors(['riset_potensial_id' => 'Riset Potensial harus memiliki Audiensi dengan status "Selesai"']);
        }


        // Get data from Audiensi
        $audiensi = $risetPotensial->audiensi;
        $validated['divisi_instansi'] = $audiensi->divisi_instansi;

        LegalitasSpktor::create($validated);

        return redirect()->route('legalitas_spktor.main')->with('success', 'Data berhasil ditambahkan');
    }

    // Menampilkan detail untuk pribadi
    public function show($id)
    {
        $legalitas = LegalitasSpktor::findOrFail($id);
        $risetPotensials = RisetPotensial::all(); // atau query sesuai kebutuhan

        return view('po.legalitas_spktor.show', compact('legalitas', 'risetPotensials'));
    }

    // Menampilkan detail untuk instansi
    public function showInstansi($id)
    {
        $legalitas = LegalitasSpktor::find($id);
        return view('po.legalitas_spktor.show_instansi', compact('legalitas'));
    }

    public function edit($id)
    {
        $legalitas = LegalitasSpktor::with('risetPotensial')->findOrFail($id);

        // Ambil riset potensial sesuai kebutuhan
        $risetPotensials = RisetPotensial::getAvailableForMou(); // atau query lain sesuai kebutuhan

        $divisi_instansi = GrupKoordinasi::pluck('divisi_instansi')->unique();
        $grupKoordinasis = GrupKoordinasi::with('risetPotensial')->get();

        return view('po.legalitas_spktor.edit', compact('legalitas', 'risetPotensials', 'divisi_instansi', 'grupKoordinasis'));
    }

    public function update(Request $request, $id)
    {
        $legalitas = LegalitasSpktor::findOrFail($id);

        $rules = [
            'riset_potensial_id' => 'required|exists:riset_potensials,id',
            'jenis_legalitas' => 'required|string',
            'program_kerjasama' => 'required|string|in:LEAD,HOL,CLP,BCF',
            'program_kerjasama.*' => 'in:LEAD,HOL,CLP,BCF',
            'detail_kerjasama' => 'required|string',
            'status_spktor' => 'required|string',
            'nomor_surat_mitra' => 'required|string',
            'nama_pihak_bcf' => 'required|string',
            'nama_pihak_mitra' => 'required|string',
            'tanggal_ttd' => 'required|date',
            'jangka_waktu' => 'required|integer',
            'jatuh_tempo' => 'required|date',
            'link_file_spktor' => 'nullable|url',
            'jenis_pemilik' => 'required|in:instansi,pribadi',
        ];

        if ($request->input('jenis_pemilik') === 'instansi') {
            $rules['nomor_surat_bcf'] = 'required|string';
        } else {
            $rules['nomor_surat_bcf'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        // Validasi bahwa riset potensial memiliki audiensi dengan status "Selesai"
        $risetPotensial = RisetPotensial::with('audiensi')->findOrFail($validated['riset_potensial_id']);
        
        if (!$risetPotensial->audiensi || $risetPotensial->audiensi->status_audiensi !== 'Selesai') {
            return redirect()->back()
                ->withInput()
                ->withErrors(['riset_potensial_id' => 'Riset Potensial harus memiliki Audiensi dengan status "Selesai"']);
        }



        // Get data from Audiensi
        $audiensi = $risetPotensial->audiensi;
        $validated['divisi_instansi'] = $audiensi->divisi_instansi;

        $legalitas->update($validated);

        return redirect()->route('legalitas_spktor.main')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $legalitas = LegalitasSpktor::findOrFail($id);
        $legalitas->delete();
        return redirect()->route('legalitas_spktor.main')->with('success', 'Data berhasil dihapus');
    }

    public function getAudiensiData($risetPotensialId)
    {
        try {
            $risetPotensial = RisetPotensial::with('audiensi')->findOrFail($risetPotensialId);
            
            if (!$risetPotensial->audiensi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Audiensi tidak ditemukan'
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'nama_instansi' => $risetPotensial->nama_instansi,
                    'jenis_instansi' => $risetPotensial->jenis_instansi,
                    'divisi_instansi' => $risetPotensial->audiensi->divisi_instansi
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function getDivisiInstansi($namaInstansi)
    {
        try {
            $divisiInstansi = GrupKoordinasi::where('nama_instansi', $namaInstansi)
                ->pluck('divisi_instansi')
                ->unique()
                ->values()
                ->all();

            return response()->json([
                'success' => true,
                'data' => $divisiInstansi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
}
