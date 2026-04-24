<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LegalitasIa extends Model
{
    use HasFactory;

    protected $table = 'legalitas_ia';

    protected $guarded = [
        'id',
    ];
    
    /**
     * Atribut yang harus disimpan di tabel legalitas_ia
     * Semua data lain diambil dari riset_potensial melalui relasi
     */
    protected $fillable = [
        'legalitas_moupks_id',
        'jenis_legalitas',
        'tahun_implementasi_kerjasama',
        'program_kerjasama',
        'detail_kerjasama',
        'status_ia',
        'nomor_surat_bcf',
        'nomor_surat_mitra',
        'nama_pihak_bcf',
        'nama_pembimbing_mahasiswa',
        'tanggal_ttd',
        'jangka_waktu',
        'jatuh_tempo',
        'link_file_ia',
        'catatan_tambahan',
        'status_kerjasama',
    ];

    protected $casts = [
        'program_kerjasama' => 'array',
        'tanggal_ttd' => 'date:Y-m-d',
        'jatuh_tempo' => 'date:Y-m-d',
    ];

    // Status constants
    const STATUS_DRAFT = 'draft';
    const STATUS_PENDING = 'pending';
    const STATUS_ACTIVE = 'active';
    const STATUS_EXPIRED = 'expired';
    const STATUS_TERMINATED = 'terminated';

    // Legalitas types
    const TYPE_IA = 'ia';

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();
    }

    /**
     * Get list of available Riset Potensial for IA creation
     */
    public static function getAvailableRisetPotensial()
    {
        return RisetPotensial::all();
    }

    public function grupKoordinasi()
    {
        return $this->belongsTo(GrupKoordinasi::class, 'id');
    }

    public function penomoranSurat()
    {
        return $this->belongsTo(PenomoranSurat::class, 'nomor_surat_bcf', 'nomor_surat');
    }
    
    public function risetPotensial()
    {
        return $this->belongsTo(RisetPotensial::class, 'riset_potensial_id');
    }

    public function mou()
    {
        return $this->belongsTo(LegalitasMoupks::class, 'legalitas_moupks_id');
    }

    /**
     * Accessor untuk mendapatkan nama instansi dari MoU
     */
    public function getNamaInstansiAttribute()
    {
        return $this->mou->nama_instansi ?? null;
    }
    
    /**
     * Accessor untuk mendapatkan jenis instansi dari MoU
     */
    public function getJenisInstansiAttribute()
    {
        return $this->mou->jenis_instansi ?? null;
    }

    /**
     * Accessor untuk mendapatkan divisi instansi dari MoU
     */
    public function getDivisiInstansiAttribute()
    {
        return $this->mou->divisi_instansi ?? null;
    }

    /**
     * Remove unused methods no longer needed
     */
    public function getInstansiData()
    {
        return null; // This method is no longer used
    }

    public function getCompleteData()
    {
        return null; // This method is no longer used
    }

    public function getDataFromMou()
    {
        return null; // This method is no longer used
    }
}