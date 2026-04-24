<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\RisetKolaborasi;

class GrupKoordinasi extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    /**
     * Atribut yang harus disimpan di tabel grup_koordinasis
     */
    protected $fillable = [
        'riset_potensial_id',
        'nama_instansi',
        'jenis_instansi',
        'divisi_instansi',
        'link_grup'
    ];

    /**
     * Get data from associated Audiensi
     */
    public function getDataFromAudiensi()
    {
        $audiensi = $this->audiensi;
        
        if (!$audiensi) {
            return null;
        }

        return [
            'nama_instansi' => $audiensi->risetPotensial->nama_instansi ?? null,
            'jenis_instansi' => $audiensi->risetPotensial->jenis_instansi ?? null,
            'divisi_instansi' => $audiensi->divisi_instansi,
            'tanggal_audiensi' => $audiensi->tanggal,
            'lokasi' => $audiensi->tempat_audiensi,
            'agenda' => $audiensi->jenis_audiensi,
            'hasil' => $audiensi->status_audiensi,
            'catatan' => $audiensi->catatan_tambahan,
        ];
    }

    /**
     * Get complete data including both Audiensi data and Grup Koordinasi specific data
     */
    public function getCompleteData()
    {
        $audiensiData = $this->getDataFromAudiensi();
        
        return array_merge($audiensiData ?? [], [
            'link_grup' => $this->link_grup,
            'nama_instansi' => $this->nama_instansi,
            'jenis_instansi' => $this->jenis_instansi,
            'divisi_instansi' => $this->divisi_instansi
        ]);
    }

    public function kontaks()
    {
        return $this->hasMany(Kontak::class, 'id_grup_koordinasis');
    }

    public function audiensi()
    {
        return $this->hasOne(Audiensi::class, 'riset_potensial_id', 'riset_potensial_id');
    }

    public function penomoranSurats()
    {
        return $this->hasMany(PenomoranSurat::class, 'grup_koordinasi_id');
    }

    public function legalitasMoupks()
    {
        return $this->hasMany(LegalitasMoupks::class, 'nama_instansi', 'nama_instansi');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); 
    }
    
    public function risetPotensial()
    {
        return $this->belongsTo(RisetPotensial::class, 'riset_potensial_id');
    }

    public function mou()
    {
        return $this->hasMany(LegalitasMoupks::class, 'id');
    }
}
