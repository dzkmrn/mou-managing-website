<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LegalitasMoupks;
use Illuminate\Support\Facades\DB;
use App\Models\GrupKoordinasi;
use App\Models\PenomoranSurat;
use App\Models\RisetPotensial;
use App\Models\Audiensi;

class LegalitasMoupksController extends Controller
{
    public function index()
    {
        $legalitas = LegalitasMouPks::with('risetPotensial')->paginate(10);
        $risetPotensials = RisetPotensial::all();
        $pendingMouCount = LegalitasMouPks::where('status_mou', 'Dikontak')->count();

        return view('po.legalitas_moupks.main', compact('legalitas', 'risetPotensials', 'pendingMouCount'));
    }

    public function create()
    {
        // Menggunakan method helper untuk mendapatkan Riset Potensial yang tersedia untuk MoU
        $risetPotensials = RisetPotensial::getAvailableForMou();

        return view('po.legalitas_moupks.create', [
            'risetPotensials' => $risetPotensials,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'riset_potensial_id' => 'required|exists:riset_potensials,id',
        'jenis_legalitas' => 'required|string',
        'program_kerjasama' => 'required|string|in:LEAD,HOL,CLP,BCF',
        'detail_kerjasama' => 'required|string',
        'status_mou' => 'required|string',
        'nomor_surat_bcf' => 'required|string',
        'nomor_surat_mitra' => 'required|string',
        'nama_pihak_bcf' => 'required|string',
        'nama_pihak_mitra' => 'required|string',
        'tanggal_ttd' => 'required|date',
        'jangka_waktu' => 'required|integer',
        'jatuh_tempo' => 'required|date',
        'link_file_mou' => 'nullable|url',
        'catatan_tambahan' => 'nullable|string'
    ]);

        // Validasi bahwa riset potensial memiliki audiensi dengan status "Selesai"
        $risetPotensial = RisetPotensial::with('audiensi')->findOrFail($validated['riset_potensial_id']);
        
        if (!$risetPotensial->audiensi || $risetPotensial->audiensi->status_audiensi !== 'Selesai') {
            return redirect()->back()
                ->withInput()
                ->withErrors(['riset_potensial_id' => 'Riset Potensial harus memiliki Audiensi dengan status "Selesai"']);
        }

        // Validasi tidak ada MoU yang sudah ada untuk riset potensial ini
        // if ($risetPotensial->mou) {
        //     return redirect()->back()
        //         ->withInput()
        //         ->withErrors(['riset_potensial_id' => 'Sudah ada MoU untuk Riset Potensial ini']);
        // }

        // Get data from Audiensi
        $audiensi = $risetPotensial->audiensi;
        $validated['divisi_instansi'] = $audiensi->divisi_instansi;

        try {
            LegalitasMoupks::create($validated);
            return redirect()->route('legalitas_moupks.main')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $legalitas = LegalitasMouPks::with('risetPotensial')->findOrFail($id);
        $risetPotensials = RisetPotensial::all(); // pastikan model dan relasi sudah benar

        return view('po.legalitas_moupks.show', compact('legalitas', 'risetPotensials'));
    }

    public function edit($id)
    {
        $legalitas = LegalitasMoupks::findOrFail($id);
        $risetPotensials = RisetPotensial::with('audiensi')->get(); // harus pakai with('audiensi')
        return view('po.legalitas_moupks.edit', compact('legalitas', 'risetPotensials'));
    }

    public function update(Request $request, $id)
    {
        $legalitas = LegalitasMoupks::findOrFail($id);

        $validated = $request->validate([
            'riset_potensial_id' => 'required|exists:riset_potensials,id',
            'jenis_legalitas' => 'required|string',
            'program_kerjasama' => 'required|string|in:LEAD,HOL,CLP,BCF',
            'detail_kerjasama' => 'required|string',
            'status_mou' => 'required|string',
            'nomor_surat_bcf' => 'required|string',
            'nomor_surat_mitra' => 'required|string',
            'nama_pihak_bcf' => 'required|string',
            'nama_pihak_mitra' => 'required|string',
            'tanggal_ttd' => 'required|date',
            'jangka_waktu' => 'required|integer',
            'jatuh_tempo' => 'required|date',
            'link_file_mou' => 'nullable|url',
            'catatan_tambahan' => 'nullable|string'
        ]);

        // Validasi bahwa riset potensial memiliki audiensi dengan status "Selesai"
        $risetPotensial = RisetPotensial::with('audiensi')->findOrFail($validated['riset_potensial_id']);
        
        if (!$risetPotensial->audiensi || $risetPotensial->audiensi->status_audiensi !== 'Selesai') {
            return redirect()->back()
                ->withInput()
                ->withErrors(['riset_potensial_id' => 'Riset Potensial harus memiliki Audiensi dengan status "Selesai"']);
        }


        // Get data from Audiensi
        $audiensi = $risetPotensial->audiensi;
        $validated['divisi_instansi'] = $audiensi->where('divisi_instansi', $request->divisi_instansi)->first();

        $legalitas->update($validated);

        return redirect()->route('legalitas_moupks.show', $legalitas->id)->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $legalitas = LegalitasMoupks::findOrFail($id);
        $legalitas->delete();
        return redirect()->route('legalitas_moupks.main')->with('success', 'Data berhasil dihapus');
    }

    public function rekapPTA(Request $request)
{
    $query = LegalitasMoupks::query();

    // Eager load relationships
    $query->with(['risetPotensial', 'risetPotensial.audiensi']);

    // Search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('risetPotensial', function ($q) use ($search) {
            $q->where('nama_instansi', 'like', "%{$search}%")
              ->orWhere('jenis_instansi', 'like', "%{$search}%");
        });
    }

    // Filters
    if ($request->filled('jenis_instansi')) {
        $query->whereHas('risetPotensial', function ($q) use ($request) {
            $q->where('jenis_instansi', $request->jenis_instansi);
        });
    }

    if ($request->filled('status_mou')) {
        $query->where('status_mou', $request->status_mou);
    }

    if ($request->filled('tahun')) {
        $query->whereYear('jatuh_tempo', $request->tahun);
    }

    // PAGINATE, not get+map
    $rekapData = $query->paginate(10);

    // Optional: transform each item if needed (misal format tanggal di view)
    // $rekapData->getCollection()->transform(function ($legalitas) {
    //     // Tambahkan field custom jika perlu, atau langsung return $legalitas
    //     return $legalitas;
    // });

    return view('po.rekap_pta.main', [
        'rekapData' => $rekapData,
        'jenisInstansiOptions' => RisetPotensial::distinct()->pluck('jenis_instansi'),
        'statusMouOptions' => LegalitasMoupks::distinct()->pluck('status_mou'),
        'tahunOptions' => LegalitasMoupks::selectRaw('YEAR(jatuh_tempo) as tahun')->distinct()->pluck('tahun'),
    ]);
}

    public function showDetail($id)
    {
        $legalitas = LegalitasMoupks::with(['risetPotensial', 'risetPotensial.audiensi'])->findOrFail($id);

        // Tambahan: Format tanggal agar tidak perlu pakai ->format() di view (jika mau clean)
        $legalitas->formatted_tanggal_ttd = $legalitas->tanggal_ttd ? \Carbon\Carbon::parse($legalitas->tanggal_ttd)->format('d M Y') : '-';
        $legalitas->formatted_jatuh_tempo = $legalitas->jatuh_tempo ? \Carbon\Carbon::parse($legalitas->jatuh_tempo)->format('d M Y') : '-';
    
        return view('po.rekap_pta.show', compact('legalitas'));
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
    
    /**
     * Form pengajuan MoU oleh Mitra
     */
    public function createMitra()
    {
        // Menggunakan method helper untuk mendapatkan Riset Potensial yang tersedia untuk MoU
        $risetPotensials = RisetPotensial::getAvailableForMou();
        
        // Hitung jumlah MoU yang pending untuk notifikasi
        $pendingMouCount = LegalitasMoupks::where('status_mou', 'Draft Sudah Dikirim oleh Mitra')->count();
        
        return view('mitra.ajukan_mou', compact('risetPotensials', 'pendingMouCount'));
    }

    /**
     * Store pengajuan MoU oleh Mitra
     */
    public function storeMitra(Request $request)
    {
        $validated = $request->validate([
            'riset_potensial_id' => 'required|exists:riset_potensials,id',
            'nomor_surat_mitra' => 'required|string|max:255',
            'tanggal_ttd' => 'required|date',
            'jatuh_tempo' => 'required|date|after_or_equal:tanggal_ttd',
            'link_file_mou' => 'required|url',
        ]);

        $risetPotensial = RisetPotensial::with('audiensi')->findOrFail($validated['riset_potensial_id']);
        if (!$risetPotensial->audiensi || $risetPotensial->audiensi->status_audiensi !== 'Selesai') {
            return redirect()->back()->withInput()->withErrors(['riset_potensial_id' => 'Riset Potensial harus memiliki Audiensi dengan status "Selesai"']);
        }
        // Hapus validasi berikut agar satu riset potensial bisa punya banyak MoU
        // if ($risetPotensial->mou) {
        //     return redirect()->back()->withInput()->withErrors(['riset_potensial_id' => 'Sudah ada MoU untuk Riset Potensial ini']);
        // }

        $legalitas = new LegalitasMoupks();
        $legalitas->riset_potensial_id = $validated['riset_potensial_id'];
        $legalitas->jenis_legalitas = 'MoU';
        $legalitas->status_mou = 'Draft Sudah Dikirim oleh Mitra';
        $legalitas->nomor_surat_mitra = $validated['nomor_surat_mitra'];
        $legalitas->tanggal_ttd = $validated['tanggal_ttd'];
        $legalitas->jatuh_tempo = $validated['jatuh_tempo'];
        $legalitas->link_file_mou = $validated['link_file_mou'];
        $legalitas->divisi_instansi = $risetPotensial->audiensi->divisi_instansi;
        $legalitas->program_kerjasama = '';
        $legalitas->detail_kerjasama = '';
        $legalitas->nomor_surat_bcf = '-';
        $legalitas->nama_pihak_bcf = '-';
        $legalitas->nama_pihak_mitra = '-';
        $legalitas->jangka_waktu = 0;
        $legalitas->catatan_tambahan = '';
        $legalitas->save();

        return redirect()->route('mitra.dashboard')->with('success', 'Pengajuan MoU berhasil dikirim.');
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
