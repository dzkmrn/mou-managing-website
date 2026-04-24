<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LegalitasSpktor extends Model
{
    use HasFactory;

    protected $table = "legalitas_spktors";

    protected $guarded = [
        'id',
    ];
    
    /**
     * Atribut yang harus disimpan di tabel legalitas_spktors
     * Semua data lain diambil dari riset_potensial melalui relasi
     */
    protected $fillable = [
        'riset_potensial_id',
        'jenis_legalitas',
        'program_kerjasama',
        'detail_kerjasama',
        'divisi_instansi',
        'detail_rencana_kolaborasi',
        'status_spktor',
        'nomor_surat_bcf',
        'nomor_surat_mitra',
        'nama_pihak_bcf',
        'nama_pihak_mitra',
        'tanggal_ttd',
        'jangka_waktu',
        'jatuh_tempo',
        'link_file_spktor',
        'catatan_tambahan',
        'status'
    ];

    protected $casts = [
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
    const TYPE_SPK = 'spk';
    const TYPE_TOR = 'tor';

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($legalitas) {
            if ($legalitas->jenis_legalitas === 'SPK' || $legalitas->jenis_legalitas === 'TOR') {
                $risetPotensial = RisetPotensial::find($legalitas->riset_potensial_id);
                if (!$risetPotensial) {
                    throw new \Exception('Riset Potensial not found.');
                }

                $audiensi = $risetPotensial->audiensi;
                if (!$audiensi || $audiensi->status_audiensi !== \App\Models\Audiensi::STATUS_SELESAI) {
                    throw new \Exception('SPK/TOR can only be created for Riset Potensial with a completed Audiensi.');
                }
            }
        });

        static::updating(function ($legalitas) {
            if ($legalitas->isDirty('riset_potensial_id') && ($legalitas->jenis_legalitas === 'SPK' || $legalitas->jenis_legalitas === 'TOR')) {
                $risetPotensial = RisetPotensial::find($legalitas->riset_potensial_id);
                if (!$risetPotensial) {
                    throw new \Exception('Riset Potensial not found.');
                }

                $audiensi = $risetPotensial->audiensi;
                if (!$audiensi || $audiensi->status_audiensi !== \App\Models\Audiensi::STATUS_SELESAI) {
                    throw new \Exception('SPK/TOR can only be updated to a Riset Potensial with a completed Audiensi.');
                }
            }
        });
    }

    /**
     * Get instansi data from Audiensi
     */
    public function getInstansiData()
    {
        $audiensi = $this->audiensi;
        
        if (!$audiensi) {
            return null;
        }

        $risetData = $audiensi->getDataFromRisetPotensial();
        
        return [
            'nama_instansi' => $risetData['nama_instansi'] ?? null,
            'jenis_instansi' => $risetData['jenis_instansi'] ?? null,
            'divisi_instansi' => $audiensi->divisi_instansi
        ];
    }

    /**
     * Get complete data including both Audiensi and SPK/TOR data
     */
    public function getCompleteData()
    {
        $instansiData = $this->getInstansiData();
        $audiensiData = $this->getDataFromAudiensi();
        
        return array_merge($instansiData ?? [], $audiensiData ?? [], [
            'jenis_legalitas' => $this->jenis_legalitas,
            'program_kerjasama' => $this->program_kerjasama,
            'detail_kerjasama' => $this->detail_kerjasama,
            'status_spktor' => $this->status_spktor,
            'nomor_surat_bcf' => $this->nomor_surat_bcf,
            'nomor_surat_mitra' => $this->nomor_surat_mitra,
            'nama_pihak_bcf' => $this->nama_pihak_bcf,
            'nama_pihak_mitra' => $this->nama_pihak_mitra,
            'tanggal_ttd' => $this->tanggal_ttd,
            'jangka_waktu' => $this->jangka_waktu,
            'jatuh_tempo' => $this->jatuh_tempo,
            'link_file_spktor' => $this->link_file_spktor,
            'catatan_tambahan' => $this->catatan_tambahan,
            'status' => $this->status
        ]);
    }

    /**
     * Get data from completed Audiensi
     */
    public function getDataFromAudiensi()
    {
        $audiensi = $this->audiensi;
        
        if (!$audiensi || $audiensi->status !== \App\Models\Audiensi::STATUS_SELESAI) {
            return null;
        }

        return [
            'tanggal_audiensi' => $audiensi->tanggal,
            'lokasi' => $audiensi->lokasi,
            'agenda' => $audiensi->agenda,
            'hasil' => $audiensi->hasil,
            'catatan' => $audiensi->catatan,
            'grup_koordinasi' => $audiensi->grupKoordinasi ? [
                'nama' => $audiensi->grupKoordinasi->nama,
                'kode' => $audiensi->grupKoordinasi->kode
            ] : null
        ];
    }

    /**
     * Get list of available Riset Potensial for SPK/TOR creation
     */
    public static function getAvailableRisetPotensial()
    {
        return RisetPotensial::whereHas('audiensi', function($query) {
            $query->where('status', \App\Models\Audiensi::STATUS_SELESAI);
        })->get();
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
        return $this->belongsTo(RisetPotensial::class);
    }

    public function audiensi()
    {
        return $this->hasOne(Audiensi::class, 'riset_potensial_id', 'riset_potensial_id');
    }

    /**
     * Accessor untuk mendapatkan nama instansi dari Audiensi
     */
    public function getNamaInstansiAttribute()
    {
        $instansiData = $this->getInstansiData();
        return $instansiData['nama_instansi'] ?? null;
    }
    
    /**
     * Accessor untuk mendapatkan jenis instansi dari Audiensi
     */
    public function getJenisInstansiAttribute()
    {
        $instansiData = $this->getInstansiData();
        return $instansiData['jenis_instansi'] ?? null;
    }

    /**
     * Accessor untuk mendapatkan divisi instansi dari Audiensi
     */
    public function getDivisiInstansiAttribute()
    {
        $instansiData = $this->getInstansiData();
        return $instansiData['divisi_instansi'] ?? null;
    }

    public function scopeFilterByAudiensiStatus($query)
    {
        return $query->whereHas('risetPotensial.audiensi', function ($q) {
            $q->where('status_audiensi', \App\Models\Audiensi::STATUS_SELESAI);
        });
    }
}