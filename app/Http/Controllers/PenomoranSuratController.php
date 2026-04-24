<?php

namespace App\Http\Controllers;

use App\Models\PenomoranSurat;
use App\Models\GrupKoordinasi;
use Illuminate\Http\Request;

class PenomoranSuratController extends Controller
{

    /**
     * @param int $number
     * @return string
     */
    public function numberToRomanRepresentation($number) {
        $map = array('M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);
        $returnValue = '';
        while ($number > 0) {
            foreach ($map as $roman => $int) {
                if($number >= $int) {
                    $number -= $int;
                    $returnValue .= $roman;
                    break;
                }
            }
        }
        return $returnValue;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penomoranSurat = PenomoranSurat::with('grupKoordinasi')->get();
        return view('po.penomoransurat.main', compact('penomoranSurat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $risetPotensials = \App\Models\RisetPotensial::all();
        $grupKoordinasis = GrupKoordinasi::with('risetPotensial')->get();
        return view('po.penomoransurat.create', compact('risetPotensials', 'grupKoordinasis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'id_grup_koordinasi' => 'required|exists:grup_koordinasis,id',
        'jenis_surat' => 'required|string',
        'penomoran_surat' => 'required|string',
        'kelas' => 'required|string|in:A,B,C',
        'sub_klasifikasi' => 'required|string',
        'program' => 'required|numeric',
        'bulan' => 'required|integer|min:1|max:12',
        'tahun' => 'required|integer|min:2000|max:' . date('Y'),
        'tujuan_perihal_surat' => 'required|string'
    ]);

    $nomorSurat = $request->penomoran_surat . "/" .
        $request->kelas . "-" . 
        $request->sub_klasifikasi . "/" .
        $request->program . "/" .
        $this->numberToRomanRepresentation($request->bulan) . "/" .
        $request->tahun;

    $penomoranSurat = PenomoranSurat::create([
        'grup_koordinasi_id' => $request->id_grup_koordinasi,
        'nomor_surat' => $nomorSurat,
        'jenis_surat' => $request->jenis_surat,
        'tujuan_perihal_surat' => $request->tujuan_perihal_surat
    ]);

    // Jika request AJAX (Accept: application/json) atau ada parameter popup
    if ($request->expectsJson() || $request->input('popup') == 1) {
        return response()->json([
            'success' => true,
            'nomor_surat' => $penomoranSurat->nomor_surat,
            'id' => $penomoranSurat->id
        ]);
    }

    return redirect()->route('penomoransurat.index')->with('success', 'Nomor Surat berhasil ditambahkan');
}


    /**
     * Display the specified resource.
     */
    public function show(PenomoranSurat $penomoranSurat)
    {
        return redirect()->route('penomoransurat.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PenomoranSurat $penomoranSurat)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PenomoranSurat $penomoranSurat)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PenomoranSurat $penomoranSurat)
    {
        //
    }
    
    
    public function getInstansi(Request $request)
    {
        $instansi = GrupKoordinasi::where('jenis_instansi', $request->jenis_instansi)->get(['id', 'nama_instansi']);
        return response()->json($instansi);
    }

    public function getDivisi(Request $request)
    {
        $namaInstansi = $request->query('nama_instansi');
        $divisi = GrupKoordinasi::where('nama_instansi', $namaInstansi)->get();

        return response()->json($divisi);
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
