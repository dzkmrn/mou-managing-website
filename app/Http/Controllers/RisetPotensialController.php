<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RisetPotensial;
use App\Models\KontakRiset;
use App\Models\AnalisisProgram;
use Illuminate\Support\Facades\DB;

class RisetPotensialController extends Controller
{
    public function main()
    {
        $riset = RisetPotensial::with('kontakRiset', 'analisisProgram')->paginate(10);
        return view('po.riset-potensial.main', compact('riset'));
    }

    public function createLembaga()
    {
        return view('po.riset-potensial.create_lembaga');
    }

    public function createUniv()
    {
        return view('po.riset-potensial.create_univ');
    }        

    public function store(Request $request)
    {
        DB::beginTransaction();
        
        try {
            $validated = $request->validate([
                'nama_instansi' => 'required|string|max:255',
                'jenis_instansi' => 'required|in:Lembaga/Komunitas,Universitas',
                'program_lsd' => 'required|array',
                'program_lsd.*' => 'in:LEAD,CLP,HOL',
                'region' => 'required|string|max:255',
                'profil' => 'required|string',
                'link_dokumen' => 'required|url',
                'status_kontrak' => 'required|in:dikontak,Belum dikontak',
                'cluster' => 'required_if:jenis_instansi,Lembaga/Komunitas',
                'sub_cluster' => 'required_if:jenis_instansi,Lembaga/Komunitas|nullable|string|max:255',
                'peran' => 'required_if:jenis_instansi,Lembaga/Komunitas|string|max:255', 
                'wilayah_jangkauan' => 'required_if:jenis_instansi,Lembaga/Komunitas',
                'kebutuhan' => [
                    'nullable',
                    'array',
                    function ($attribute, $value, $fail) {
                        // Tambahkan pengecekan jika value null atau bukan array
                        if (is_array($value) && in_array('Tidak', $value) && count($value) > 1) {
                            $fail('Jika memilih "Tidak", tidak boleh memilih opsi lain.');
                        }
                    }
                ],
                'kebutuhan.*' => 'required_if:jenis_instansi,Lembaga/Komunitas|in:Tidak,Surat Undangan Audiensi,Surat Permohonan Kerjasama',
                'kontak.*.nama' => 'required|string|max:255',
                'kontak.*.jabatan' => 'required|string|max:255',
                'kontak.*.no_telp' => 'required|string|max:20',
                'kontak.*.email' => 'required|email',
                'analisis.strength' => 'required|string',
                'analisis.weakness' => 'required|string',
                'analisis.opportunities' => 'required|string',
                'analisis.challenges' => 'required|string',
            ]);
    
            // Process array fields
            $validated['program_lsd'] = implode(', ', $validated['program_lsd']);
            $validated['kebutuhan'] = isset($validated['kebutuhan']) ? implode(', ', $validated['kebutuhan']) : null;
    
            // Create main record
            $riset = RisetPotensial::create([
                'nama_instansi' => $validated['nama_instansi'],
                'jenis_instansi' => $validated['jenis_instansi'],
                'program_lsd' => $validated['program_lsd'],
                'region' => $validated['region'],
                'status_kontrak' => $validated['status_kontrak'],
                'cluster' => $validated['cluster'] ?? null,
                'sub_cluster' => $validated['sub_cluster'] ?? null,
                'peran' => $validated['peran'] ?? null,
                'wilayah_jangkauan' => $validated['wilayah_jangkauan'] ?? null,
                'kebutuhan' => $validated['kebutuhan'],
                'profil' => $validated['profil'],
                'link_dokumen' => $validated['link_dokumen'],
                'lsd_kolaborasi' => $request->lsd_kolaborasi, 
                'detail_rencana_kolaborasi' => $request->detail_rencana_kolaborasi 
            ]);

            foreach ($validated['kontak'] as $kontakData) {  
                KontakRiset::create([
                    'id_riset_potensials' => $riset->id,
                    'nama' => $kontakData['nama'],
                    'jabatan' => $kontakData['jabatan'],
                    'no_telp' => $kontakData['no_telp'],
                    'email' => $kontakData['email']
                ]);
            }

            AnalisisProgram::create([
                'id_riset_potensials' => $riset->id,
                'strength' => $validated['analisis']['strength'],  
                'weakness' => $validated['analisis']['weakness'],
                'opportunities' => $validated['analisis']['opportunities'],
                'challenges' => $validated['analisis']['challenges']
            ]);

            DB::commit();
            return redirect()->route('riset-potensial.main')->with('success', 'Data berhasil disimpan');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Gagal menyimpan data: '.$e->getMessage()]);
        }
    }

    public function show($id)
    {
        $riset = RisetPotensial::with('kontakRiset', 'analisisProgram')->findOrFail($id);
        return view('po.riset-potensial.show', compact('riset'));
    }

    public function editLembaga($id)
    {
        $riset = RisetPotensial::with('kontakRiset', 'analisisProgram')->findOrFail($id);
        return view('po.riset-potensial.edit_lembaga', compact('riset'));
    }

    public function editUniv($id)
    {
        $riset = RisetPotensial::with('kontakRiset', 'analisisProgram')->findOrFail($id);
        return view('po.riset-potensial.edit_univ', compact('riset'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_instansi' => 'required|string|max:255',
            'jenis_instansi' => 'required|in:Lembaga/Komunitas,Universitas',
            'program_lsd' => 'required|array',
            'program_lsd.*' => 'in:LEAD,CLP,HOL',
            'region' => 'required|string|max:255',
            'profil' => 'required|string',
            'link_dokumen' => 'required|url',
            'status_kontrak' => 'required|in:dikontak,Belum dikontak',
            'cluster' => 'required_if:jenis_instansi,Lembaga/Komunitas|nullable|string|max:255',
            'sub_cluster' => 'nullable|string|max:255',
            'peran' => 'required_if:jenis_instansi,Lembaga/Komunitas|nullable|string|max:255',
            'wilayah_jangkauan' => 'required_if:jenis_instansi,Lembaga/Komunitas|nullable|string',
            'lsd_kolaborasi' => 'nullable|string|max:255',
            'detail_rencana_kolaborasi' => 'nullable|string',
            'kebutuhan' => [
                'nullable',
                'array',
                function ($attribute, $value, $fail) use ($request) {
                    // Validasi untuk kedua jenis instansi
                    if (in_array($request->jenis_instansi, ['Lembaga/Komunitas', 'Universitas'])) {
                        if (in_array('Tidak', $value) && count($value) > 1) {
                            $fail('Jika memilih "Tidak", tidak boleh memilih opsi lain.');
                        }
                    }
                }
            ],
            'kebutuhan.*' => 'required_if:jenis_instansi,Lembaga/Komunitas|in:Tidak,Surat Undangan Audiensi,Surat Permohonan Kerjasama',
            'kontak' => 'required|array|min:1',
            'kontak.*.nama' => 'required|string|max:255',
            'kontak.*.jabatan' => 'required|string|max:255',
            'kontak.*.no_telp' => 'required|string|max:20',
            'kontak.*.email' => 'required|email',
            'analisis.strength' => 'required|string',
            'analisis.weakness' => 'required|string',
            'analisis.opportunities' => 'required|string',
            'analisis.challenges' => 'required|string',
        ]);

        // Process array fields
        $validated['program_lsd'] = implode(', ', $validated['program_lsd']);
        $kebutuhanArr = $validated['kebutuhan'] ?? ['Tidak'];
        $validated['kebutuhan'] = implode(', ', $kebutuhanArr);

        $riset = RisetPotensial::findOrFail($id);
        $riset->update($validated);

        // Update kontak
        KontakRiset::where('id_riset_potensials', $id)->delete();
        foreach ($request->kontak as $kontakData) {
            KontakRiset::create([
                'id_riset_potensials' => $id,
                'nama' => $kontakData['nama'],
                'jabatan' => $kontakData['jabatan'],
                'no_telp' => $kontakData['no_telp'],
                'email' => $kontakData['email']
            ]);
        }

        // Update analisis
        $riset->analisisProgram()->update([
            'strength' => $request->analisis['strength'],
            'weakness' => $request->analisis['weakness'],
            'opportunities' => $request->analisis['opportunities'],
            'challenges' => $request->analisis['challenges']
        ]);

        return redirect()->route('riset-potensial.show', $id)->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $riset = RisetPotensial::findOrFail($id);
        $riset->kontakRiset()->delete();
        $riset->analisisProgram()->delete();
        $riset->delete();
    
        return redirect()->route('riset-potensial.main')->with('success', 'Data berhasil dihapus');
    }
}