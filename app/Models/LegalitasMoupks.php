<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class LegalitasMoupks extends Model
{
    use HasFactory;

    protected $table = "legalitas_moupkss";

    protected $guarded = [
        'id',
    ];

    protected $fillable = [
        'riset_potensial_id',
        'jenis_legalitas',
        'program_kerjasama',
        'detail_kerjasama',
        'status_mou',
        'nomor_surat_bcf',
        'nomor_surat_mitra',
        'nama_pihak_bcf',
        'nama_pihak_mitra',
        'tanggal_ttd',
        'jangka_waktu',
        'jatuh_tempo',
        'link_file_mou',
        'catatan_tambahan',
        'status',
        'divisi_instansi'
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
    const TYPE_MOU = 'mou';
    const TYPE_PKS = 'pks';

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Validasi soft - tidak throw exception, hanya log warning
        static::creating(function ($legalitas) {
            $risetPotensial = RisetPotensial::find($legalitas->riset_potensial_id);
            
            if (!$risetPotensial) {
                Log::warning('Legalitas MOU/PKS creation attempted with non-existent Riset Potensial ID: ' . $legalitas->riset_potensial_id);
                return false;
            }
            
            $audiensi = $risetPotensial->audiensi;
            if (!$audiensi) {
                Log::warning('Legalitas MOU/PKS creation attempted without Audiensi for Riset Potensial ID: ' . $legalitas->riset_potensial_id);
                return false;
            }
            
            if ($audiensi->status_audiensi !== 'Selesai') {
                Log::warning('Legalitas MOU/PKS creation attempted with Audiensi status: ' . $audiensi->status_audiensi);
                return false;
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
     * Get complete data including both Audiensi and MOU/PKS data
     */
    public function getCompleteData()
    {
        $instansiData = $this->getInstansiData();
        $audiensiData = $this->getDataFromAudiensi();
        
        return array_merge($instansiData ?? [], $audiensiData ?? [], [
            'jenis_legalitas' => $this->jenis_legalitas,
            'program_kerjasama' => $this->program_kerjasama,
            'detail_kerjasama' => $this->detail_kerjasama,
            'status_mou' => $this->status_mou,
            'nomor_surat_bcf' => $this->nomor_surat_bcf,
            'nomor_surat_mitra' => $this->nomor_surat_mitra,
            'nama_pihak_bcf' => $this->nama_pihak_bcf,
            'nama_pihak_mitra' => $this->nama_pihak_mitra,
            'tanggal_ttd' => $this->tanggal_ttd,
            'jangka_waktu' => $this->jangka_waktu,
            'jatuh_tempo' => $this->jatuh_tempo,
            'link_file_mou' => $this->link_file_mou,
            'catatan_tambahan' => $this->catatan_tambahan,
            'status' => $this->status
        ]);
    }

    /**
     * Scope to get only MOU entries that have completed Audiensi
     */
    public function scopeWithCompletedAudiensi($query)
    {
        return $query->whereHas('audiensi', function($q) {
            $q->where('status_audiensi', Audiensi::STATUS_SELESAI);
        });
    }

    /**
     * Get data from completed Audiensi
     */
    public function getDataFromAudiensi()
    {
        $audiensi = $this->audiensi;
        
        if (!$audiensi || $audiensi->status_audiensi !== Audiensi::STATUS_SELESAI) {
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
     * Get list of available Riset Potensial for MOU creation
     */
    public static function getAvailableRisetPotensial()
    {
        return RisetPotensial::whereHas('audiensi', function($query) {
            $query->where('status_audiensi', Audiensi::STATUS_SELESAI);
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
        return $this->belongsTo(RisetPotensial::class, 'riset_potensial_id');
    }

    public function audiensi()
    {
        return $this->hasOne(Audiensi::class, 'riset_potensial_id', 'riset_potensial_id');
    }

    /**
     * Check if PKS can be created (must have active MOU)
     */
    public function canCreatePKS()
    {
        if ($this->jenis_legalitas !== self::TYPE_MOU) {
            return false;
        }

        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Get the related PKS if exists
     */
    public function relatedPKS()
    {
        return $this->hasOne(LegalitasMoupks::class, 'riset_potensial_id', 'riset_potensial_id')
            ->where('jenis_legalitas', self::TYPE_PKS);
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
}