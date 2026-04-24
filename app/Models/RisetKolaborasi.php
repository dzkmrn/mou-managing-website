<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RisetKolaborasi extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    /**
     * Atribut yang harus disimpan di tabel riset_kolaborasis
     * Semua data lain diambil dari riset_potensial melalui relasi
     */
    protected $fillable = [
        'riset_potensial_id',
        'legalitas_moupks_id',
        'lsd_kolaborasi',
        'detail_rencana_kolaborasi',
        'status_kerjasama'
    ];

    // Status constants
    const STATUS_ACTIVE = 'active';
    const STATUS_EXPIRED = 'expired';
    const STATUS_TERMINATED = 'terminated';
    const STATUS_DRAFT = 'draft';

    public function kontak()
    {
        return $this->hasMany(KontakRisetKolaborasi::class);
    }

    public function analisis()
    {
        return $this->hasOne(AnalisisKolaborasiProgram::class);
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
     * Get instansi data from MoU
     */
    public function getInstansiData()
    {
        $mou = $this->mou;
        
        if (!$mou) {
            return null;
        }

        return [
            'nama_instansi' => $mou->nama_instansi,
            'jenis_instansi' => $mou->jenis_instansi,
            'divisi_instansi' => $mou->divisi_instansi
        ];
    }

    /**
     * Get data from Riset Potensial
     */
    public function getRisetPotensialData()
    {
        $risetPotensial = $this->risetPotensial;
        
        if (!$risetPotensial) {
            return null;
        }

        return [
            'provinsi' => $risetPotensial->region,
            'program_lsd' => $risetPotensial->program_lsd,
            'kontak' => $risetPotensial->kontakRiset
        ];
    }

    /**
     * Get complete data including both MoU and Riset Potensial data
     */
    public function getCompleteData()
    {
        $instansiData = $this->getInstansiData();
        $risetPotensialData = $this->getRisetPotensialData();
        
        return array_merge($instansiData ?? [], $risetPotensialData ?? [], [
            'lsd_kolaborasi' => $this->lsd_kolaborasi,
            'detail_rencana_kolaborasi' => $this->detail_rencana_kolaborasi,
            'status_kerjasama' => $this->status_kerjasama
        ]);
    }

    /**
     * Update status based on MoU dates
     */
    public function updateStatus()
    {
        $mou = $this->mou;
        
        if (!$mou) {
            $this->status_kerjasama = self::STATUS_DRAFT;
            return;
        }

        $now = Carbon::now();
        $tanggalTtd = Carbon::parse($mou->tanggal_ttd);
        $jatuhTempo = Carbon::parse($mou->jatuh_tempo);

        if ($now->lt($tanggalTtd)) {
            $this->status_kerjasama = self::STATUS_DRAFT;
        } elseif ($now->gt($jatuhTempo)) {
            $this->status_kerjasama = self::STATUS_EXPIRED;
        } else {
            $this->status_kerjasama = self::STATUS_ACTIVE;
        }

        // Jangan panggil save() di sini karena akan menyebabkan infinite loop
        // Status akan disimpan otomatis saat model disimpan
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($risetKolaborasi) {
            $risetKolaborasi->updateStatus();
        });
    }

    /**
     * Accessor untuk mendapatkan nama instansi dari MoU, fallback ke Riset Potensial jika null
     */
    public function getNamaInstansiAttribute()
    {
        return $this->mou->nama_instansi ?? $this->risetPotensial->nama_instansi ?? null;
    }
    
    /**
     * Accessor untuk mendapatkan jenis instansi dari MoU, fallback ke Riset Potensial jika null
     */
    public function getJenisInstansiAttribute()
    {
        return $this->mou->jenis_instansi ?? $this->risetPotensial->jenis_instansi ?? null;
    }

    /**
     * Accessor untuk mendapatkan divisi instansi dari MoU
     */
    public function getDivisiInstansiAttribute()
    {
        return $this->mou->divisi_instansi ?? null;
    }

    /**
     * Accessor untuk mendapatkan provinsi dari Riset Potensial
     */
    public function getProvinsiAttribute()
    {
        return $this->risetPotensial->region ?? null;
    }

    /**
     * Accessor untuk mendapatkan program LSD dari Riset Potensial
     */
    public function getProgramLsdAttribute()
    {
        return $this->risetPotensial->program_lsd ?? null;
    }

    /**
     * Accessor untuk mendapatkan kontak dari Riset Potensial
     */
    public function getKontakAttribute()
    {
        return $this->risetPotensial->kontakRiset ?? null;
    }
}