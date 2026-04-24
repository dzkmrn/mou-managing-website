<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenomoranSurat extends Model
{
    protected $guarded = ['id'];
    
    /**
     * Atribut yang harus disimpan di tabel penomoran_surats
     */
    protected $fillable = [
        'grup_koordinasi_id',
        'jenis_surat',
        'nomor_surat',
        'tujuan_perihal_surat'
    ];

    public function grupKoordinasi()
    {
        return $this->belongsTo(GrupKoordinasi::class, 'grup_koordinasi_id');
    }
    
    /**
     * Mendapatkan riset potensial melalui grup koordinasi
     */
    public function risetPotensial()
    {
        return $this->grupKoordinasi ? $this->grupKoordinasi->risetPotensial() : null;
    }
    
    /**
     * Accessor untuk mendapatkan nama instansi dari riset potensial
     */
    public function getNamaInstansiAttribute()
    {
        return $this->grupKoordinasi ? $this->grupKoordinasi->nama_instansi : null;
    }
    
    /**
     * Accessor untuk mendapatkan jenis instansi dari riset potensial
     */
    public function getJenisInstansiAttribute()
    {
        return $this->grupKoordinasi ? $this->grupKoordinasi->jenis_instansi : null;
    }
}
