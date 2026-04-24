<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;
use App\Models\GrupKoordinasi;

class KontakController extends Controller
{
    /**
     * Tampilkan daftar kontak.
     */
    public function index($id)
    {
        dd($id);
    }

    /**
     * Tampilkan form untuk membuat kontak baru.
     */
    public function create()
    {
        //
    }

    /**
     * Simpan kontak baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_grup_koordinasis' => 'required|exists:grup_koordinasis,id',
            'nama_kontak' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'no_hp' => 'required|string|max:15',
            'email' => 'nullable|email|max:255',
            'status_aktif' => 'required|boolean',
            'status' => 'required|string|max:255',
        ]);

        Kontak::create($request->all());

        return redirect()->route('grupkoordinasi.show', $request->id_grup_koordinasis)->with('success', 'Kontak berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail kontak.
     */
    public function show(Kontak $kontak)
    {
        //
    }

    /**
     * Tampilkan form edit kontak.
     */
    public function edit(Kontak $kontak)
    {
        //
    }

    /**
     * Update data kontak.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kontak' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'status_aktif' => 'required|boolean',
            'status' => 'required|string|max:255',
        ]);

        $kontak = Kontak::findOrFail($id);
        $kontak->update([
            'nama_kontak' => $request->nama_kontak,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'status_aktif' => $request->status_aktif,
            'status' => $request->status,
        ]);

        
        return redirect()->route('grupkoordinasi.show', $kontak->id_grup_koordinasis)->with('success', 'Kontak berhasil dihapus!');
    }


    /**
     * Hapus kontak.
     */
    public function delete($id)
    {
        $kontak = Kontak::findOrFail($id);
        $kontak->delete();
        
        return redirect()->route('grupkoordinasi.show', $kontak->id_grup_koordinasis)->with('success', 'Kontak berhasil dihapus!');
    }
}
