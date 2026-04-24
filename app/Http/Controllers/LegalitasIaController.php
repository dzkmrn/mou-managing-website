<?php

namespace App\Http\Controllers;

use App\Models\LegalitasIa;
use App\Models\GrupKoordinasi;
use App\Models\PenomoranSurat;
use App\Models\LegalitasMoupks;
use Illuminate\Http\Request;

class LegalitasIaController extends Controller
{
    public function index()
    {
        $legalitasIas = LegalitasIa::with(['mou.risetPotensial'])->paginate(10);
        $mous = LegalitasMoupks::where('status_mou', 'Selesai')->with('risetPotensial')->get();
        $grupKoordinasis = GrupKoordinasi::all();
        $divisi_instansi = GrupKoordinasi::pluck('divisi_instansi')->unique();
        $nomor_surat_options = PenomoranSurat::pluck('nomor_surat', 'id');

        return view('po.legalitas_ia.main', compact(
            'legalitasIas',
            'mous',
            'grupKoordinasis',
            'divisi_instansi',
            'nomor_surat_options'
        ));
    }

    public function create()
    {
        $mous = LegalitasMoupks::where('status_mou', 'Selesai')->with('risetPotensial')->get();
        $grupKoordinasis = GrupKoordinasi::all();
        $divisi_instansi = GrupKoordinasi::pluck('divisi_instansi')->unique();
        return view('po.legalitas_ia.create', [
            'mous' => $mous,
            'grupKoordinasis' => $grupKoordinasis,
            'divisi_instansi' => $divisi_instansi,
            'nomor_surat_options' => PenomoranSurat::pluck('nomor_surat', 'id')
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'legalitas_moupks_id' => 'required|exists:legalitas_moupkss,id',
            'divisi_instansi' => 'nullable|string',
            'status_kerjasama' => 'required|string',
            'tahun_implementasi_kerjasama' => 'required|integer',
            'program_kerjasama' => 'required|string',
            'nomor_surat_bcf' => 'required|string',
            'nomor_surat_mitra' => 'required|string',
            'nama_pihak_bcf' => 'required|string',
            'nama_pembimbing_mahasiswa' => 'required|string',
            'link_file_ia' => 'nullable|string',
            'tanggal_ttd' => 'nullable|date',
            'jatuh_tempo' => 'nullable|date',
        ]);
        $mou = LegalitasMoupks::find($validated['legalitas_moupks_id']);
        if (!$mou || $mou->status_mou !== 'Selesai') {
            return redirect()->back()->withInput()->withErrors(['legalitas_moupks_id' => 'Pilih MoU dengan status Selesai']);
        }
        LegalitasIa::create($validated);
        return redirect()->route('legalitas_ia.main')->with('success', 'Data berhasil disimpan');
    }

    public function show($id)
    {
        $legalitasIa = LegalitasIa::findOrFail($id);
        $mous = LegalitasMoupks::where('status_mou', 'Selesai')->with('risetPotensial')->get();
        $grupKoordinasis = GrupKoordinasi::all();
        $divisi_instansi = GrupKoordinasi::pluck('divisi_instansi')->unique();
        $nomor_surat_options = PenomoranSurat::pluck('nomor_surat', 'id');

        return view('po.legalitas_ia.show', compact(
            'legalitasIa',
            'mous',
            'grupKoordinasis',
            'divisi_instansi',
            'nomor_surat_options'
        ));
    }

    public function edit($id)
    {
        $legalitasIa = LegalitasIa::with('mou')->findOrFail($id);
        $mous = LegalitasMoupks::where('status_mou', 'Selesai')->with('risetPotensial')->get();
        $grupKoordinasis = GrupKoordinasi::all();
        $divisi_instansi = GrupKoordinasi::pluck('divisi_instansi')->unique();
        return view('po.legalitas_ia.edit', compact('legalitasIa', 'mous', 'grupKoordinasis', 'divisi_instansi'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'legalitas_moupks_id' => 'required|exists:legalitas_moupkss,id',
            'divisi_instansi' => 'nullable|string',
            'status_kerjasama' => 'required|string',
            'tahun_implementasi_kerjasama' => 'required|integer',
            'program_kerjasama' => 'required|string',
            'nomor_surat_bcf' => 'required|string',
            'nomor_surat_mitra' => 'required|string',
            'nama_pihak_bcf' => 'required|string',
            'nama_pembimbing_mahasiswa' => 'required|string',
            'link_file_ia' => 'nullable|string',
            'tanggal_ttd' => 'nullable|date',
            'jatuh_tempo' => 'nullable|date',
        ]);
        $mou = LegalitasMoupks::find($validated['legalitas_moupks_id']);
        if (!$mou || $mou->status_mou !== 'Selesai') {
            return redirect()->back()->withInput()->withErrors(['legalitas_moupks_id' => 'Pilih MoU dengan status Selesai']);
        }
        $legalitasIa = LegalitasIa::findOrFail($id);
        $legalitasIa->update($validated);
        return redirect()->route('legalitas_ia.main')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $legalitasIa = LegalitasIa::findOrFail($id);
        $legalitasIa->delete();
        return redirect()->route('legalitas_ia.main')->with('success', 'Data berhasil dihapus');
    }

    public function getAudiensiData($risetPotensialId)
    {
        try {
            $risetPotensial = \App\Models\RisetPotensial::with('audiensi')->findOrFail($risetPotensialId);
            
            if (!$risetPotensial->audiensi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Audiensi tidak ditemukan'
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'nama_instansi' => $risetPotensial->audiensi->nama_instansi,
                    'jenis_instansi' => $risetPotensial->audiensi->jenis_instansi,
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

            \Log::info('Query divisi_instansi:', ['nama_instansi' => $namaInstansi, 'result' => $divisiInstansi]);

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