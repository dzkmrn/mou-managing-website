<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RisetKolaborasi;
use App\Models\RisetPotensial;
use App\Models\KontakRisetKolaborasi;
use App\Models\AnalisisKolaborasiProgram;
use App\Models\LegalitasMoupks;
use Illuminate\Support\Facades\DB;

class RisetKolaborasiController extends Controller
{
    public function main()
    {
        $kolaborasi = RisetKolaborasi::with('kontak', 'analisis', 'risetPotensial', 'mou')->paginate(10);
        return view('po.riset-kolaborasi.main', compact('kolaborasi'));
    }

    public function create()
    {
        // Hanya mengambil Riset Potensial yang memiliki MoU dengan status 'Selesai'
        $instansi = RisetPotensial::whereHas('mou', function($query) {
            $query->where('status_mou', 'Selesai');
        })->with('mou', 'kontakRiset')->get();
        return view('po.riset-kolaborasi.create', compact('instansi'));
    }

    public function store(Request $request)
    {
        file_put_contents(storage_path('logs/debug.txt'), json_encode($request->all()));

        $validated = $request->validate([
            'riset_potensial_id' => 'required|exists:riset_potensials,id',
            'lsd_kolaborasi' => 'required|array|min:1',
            'lsd_kolaborasi.*' => 'in:LEAD,CLP,HOL,BCF',
            'detail_rencana_kolaborasi' => 'required|string',
            'kontak' => 'required|array|min:1',
            'kontak.*.nama' => 'required|string',
            'kontak.*.jabatan' => 'required|string',
            'kontak.*.no_telp' => 'required|string',
            'kontak.*.email' => 'required|email',
            'analisis.strength' => 'required|string',
            'analisis.weakness' => 'required|string',
            'analisis.opportunities' => 'required|string',
            'analisis.challenges' => 'required|string',
        ], [
            'riset_potensial_id.required' => 'Instansi harus dipilih.',
            'riset_potensial_id.exists' => 'Instansi yang dipilih tidak valid.',
            'kontak.required' => 'Kontak instansi wajib diisi.',
            'kontak.array' => 'Format kontak tidak valid.',
            'kontak.min' => 'Minimal satu kontak harus diisi.',
            'kontak.*.nama.required' => 'Nama kontak wajib diisi.',
            'kontak.*.jabatan.required' => 'Jabatan kontak wajib diisi.',
            'kontak.*.no_telp.required' => 'No. telp kontak wajib diisi.',
            'kontak.*.email.required' => 'Email kontak wajib diisi.',
            'kontak.*.email.email' => 'Format email kontak tidak valid.'
        ]);
        if (!isset($validated['kontak']) || !is_array($validated['kontak']) || count($validated['kontak']) < 1) {
            return redirect()->back()->withInput()->withErrors(['kontak' => 'Kontak instansi wajib diisi.']);
        }

        DB::beginTransaction();
        
        try {
            file_put_contents(storage_path('logs/debug_step1.txt'), 'Step 1: Starting transaction');
            
            // Validate that the Riset Potensial has a MoU with status 'Selesai'
            $risetPotensial = RisetPotensial::with('mou')->find($validated['riset_potensial_id']);
            file_put_contents(storage_path('logs/debug_step2.txt'), 'Step 2: Found Riset Potensial - ' . json_encode($risetPotensial));
            
            if (!$risetPotensial->mou->first() || $risetPotensial->mou->first()->status_mou !== 'Selesai') {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['riset_potensial_id' => 'Riset Potensial harus memiliki MoU dengan status Selesai']);
            }

            file_put_contents(storage_path('logs/debug_step3.txt'), 'Step 3: MoU validation passed');

            // Hanya menyimpan ID riset potensial dan data spesifik kolaborasi
            // Data lainnya akan diambil dari relasi riset potensial
            $kolaborasiData = [
                'riset_potensial_id' => $validated['riset_potensial_id'],
                'legalitas_moupks_id' => $risetPotensial->mou->first()->id,
                'lsd_kolaborasi' => $validated['lsd_kolaborasi'],
                'detail_rencana_kolaborasi' => $validated['detail_rencana_kolaborasi']
            ];
            
            file_put_contents(storage_path('logs/debug_step4.txt'), 'Step 4: Creating RisetKolaborasi with data - ' . json_encode($kolaborasiData));
            
            $kolaborasi = RisetKolaborasi::create($kolaborasiData);
            
            file_put_contents(storage_path('logs/debug_step5.txt'), 'Step 5: RisetKolaborasi created - ' . json_encode($kolaborasi));

            foreach ($validated['kontak'] as $kontakData) {
                file_put_contents(storage_path('logs/debug_step6.txt'), 'Step 6: Creating KontakRisetKolaborasi - ' . json_encode($kontakData));
                
                KontakRisetKolaborasi::create([
                    'riset_kolaborasi_id' => $kolaborasi->id,
                    'nama' => $kontakData['nama'],
                    'jabatan' => $kontakData['jabatan'],
                    'no_telp' => $kontakData['no_telp'],
                    'email' => $kontakData['email']
                ]);
            }

            file_put_contents(storage_path('logs/debug_step7.txt'), 'Step 7: Creating AnalisisKolaborasiProgram');

            AnalisisKolaborasiProgram::create([
                'riset_kolaborasi_id' => $kolaborasi->id,
                'strength' => $validated['analisis']['strength'],
                'weakness' => $validated['analisis']['weakness'],
                'opportunities' => $validated['analisis']['opportunities'],
                'challenges' => $validated['analisis']['challenges']
            ]);

            file_put_contents(storage_path('logs/debug_step8.txt'), 'Step 8: Committing transaction');

            DB::commit();
            return redirect()->route('riset-kolaborasi.main')->with('success', 'Kolaborasi berhasil dibuat');

        } catch (\Exception $e) {
            file_put_contents(storage_path('logs/debug_error.txt'), 'Error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Gagal menyimpan data: '.$e->getMessage()]);
        }
    }

    public function show($id)
    {
        $kolaborasi = RisetKolaborasi::with('kontak', 'analisis', 'risetPotensial', 'mou')->findOrFail($id);
        return view('po.riset-kolaborasi.show', compact('kolaborasi'));
    }

    public function edit($id)
    {
        $kolaborasi = RisetKolaborasi::with('kontak', 'analisis', 'risetPotensial', 'mou')->findOrFail($id);
        $instansi = RisetPotensial::whereHas('mou', function($query) {
            $query->where('status_mou', 'Selesai');
        })->with('mou', 'kontakRiset')->get();
        return view('po.riset-kolaborasi.edit', compact('kolaborasi', 'instansi'));
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'riset_potensial_id' => 'required|exists:riset_potensials,id',
                'lsd_kolaborasi' => 'required|array|min:1',
                'lsd_kolaborasi.*' => 'in:LEAD,CLP,HOL,BCF',
                'detail_rencana_kolaborasi' => 'required|string',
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

            // Validate that the Riset Potensial has a MoU with status 'Selesai'
            $risetPotensial = RisetPotensial::with('')->find($validated['riset_potensial_id']);
            if (!$risetPotensial->mou->first() || $risetPotensial->mou->first()->status_mou !== 'Selesai') {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['riset_potensial_id' => 'Riset Potensial harus memiliki MoU dengan status Selesai']);
            }

            $kolaborasi = RisetKolaborasi::findOrFail($id);

            // Hanya update ID riset potensial dan data spesifik kolaborasi
            // Data lainnya akan diambil dari relasi riset potensial
            $kolaborasi->update([
                'riset_potensial_id' => $validated['riset_potensial_id'],
                'legalitas_moupks_id' => $risetPotensial->mou->first()->id,
                'lsd_kolaborasi' => $validated['lsd_kolaborasi'],
                'detail_rencana_kolaborasi' => $validated['detail_rencana_kolaborasi']
            ]);

            // Update kontak
            KontakRisetKolaborasi::where('riset_kolaborasi_id', $id)->delete();
            foreach ($validated['kontak'] as $kontakData) {
                KontakRisetKolaborasi::create([
                    'riset_kolaborasi_id' => $id,
                    'nama' => $kontakData['nama'],
                    'jabatan' => $kontakData['jabatan'],
                    'no_telp' => $kontakData['no_telp'],
                    'email' => $kontakData['email']
                ]);
            }

            // Update analisis
            $kolaborasi->analisis()->update([
                'strength' => $validated['analisis']['strength'],
                'weakness' => $validated['analisis']['weakness'],
                'opportunities' => $validated['analisis']['opportunities'],
                'challenges' => $validated['analisis']['challenges']
            ]);

            DB::commit();
            return redirect()->route('riset-kolaborasi.show', $id)->with('success', 'Data berhasil diupdate');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Gagal mengupdate data: '.$e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $kolaborasi = RisetKolaborasi::findOrFail($id);
            $kolaborasi->kontak()->delete();
            $kolaborasi->analisis()->delete();
            $kolaborasi->delete();
        });

        return redirect()->route('riset-kolaborasi.main')->with('success', 'Data kolaborasi berhasil dihapus');
    }
}