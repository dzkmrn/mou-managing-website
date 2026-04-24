<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RisetPotensial extends Model
{
    use HasFactory;

    protected $guarded = [
        'id',
    ];

    protected $fillable = [
        'nama_instansi',
        'jenis_instansi',
        'program_lsd',
        'kebutuhan',
        'status',
        'catatan',
        'region',
        'profil',
        'link_dokumen',
        'status_kontrak',
        'cluster',
        'sub_cluster',
        'peran',
        'wilayah_jangkauan',
        'lsd_kolaborasi',
        'detail_rencana_kolaborasi'
    ];

    protected $casts = [
        'program_lsd' => 'array',
        'kebutuhan' => 'array',
    ];

    // Status constants
    const STATUS_DRAFT = 'draft';
    const STATUS_PENDING = 'pending';
    const STATUS_DIKONTAK = 'dikontak';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    public function kontakRiset()
    {
        return $this->hasMany(KontakRiset::class, 'id_riset_potensials');
    }

    public function analisisProgram()
    {
        return $this->hasOne(AnalisisProgram::class, 'id_riset_potensials');
    }

    public function audiensi()
    {
        return $this->hasOne(Audiensi::class, 'riset_potensial_id');
        return $this->belongsTo(Audiensi::class, 'audiensi_id');
    }

    public function mou()
    {
        // return $this->hasMany(LegalitasMoupks::class, 'riset_potensial_id');
        return $this->hasMany(\App\Models\LegalitasMoupks::class, 'riset_potensial_id');
    }
    

    /**
     * Check if this Riset Potensial can create Audiensi
     */
    public function canCreateAudiensi()
    {
        return $this->status_kontrak === 'dikontak';
    }

    /**
     * Check if this Riset Potensial can create MoU
     */
    public function canCreateMou()
    {
        return $this->audiensi && $this->audiensi->status_audiensi === 'Selesai';
    }

    /**
     * Get available Riset Potensial for Audiensi creation
     */
    public static function getAvailableForAudiensi()
    {
        return self::where('status_kontrak', 'dikontak')->get();
    }

    /**
     * Get available Riset Potensial for MoU creation
     */
    public static function getAvailableForMou()
    {
        return self::whereHas('audiensi', function($query) {
            $query->where('status_audiensi', 'Selesai');
        })->with('audiensi')->get();
    }
}
