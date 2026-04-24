<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Audiensi extends Model
{
    use HasFactory;

    protected $guarded = [
        'id'
    ];

    protected $fillable = [
        'user_id',
        'riset_potensial_id',
        'divisi_instansi',
        'tanggal',
        'jam',
        'jenis_audiensi',
        'status_audiensi',
        'tempat_audiensi',
        'link_dokumentasi',
        'catatan_tambahan',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'jam' => 'datetime:H:i',
    ];

    // Status constants
    const STATUS_BELUM_AUDIENSI = 'Belum audiensi';
    const STATUS_RE_AUDIENSI = 'Re-audiensi';
    const STATUS_SELESAI = 'Selesai';

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Validasi soft - tidak throw exception, hanya log warning
        static::creating(function ($audiensi) {
            $risetPotensial = RisetPotensial::find($audiensi->riset_potensial_id);
            
            if (!$risetPotensial) {
                Log::warning('Audiensi creation attempted with non-existent Riset Potensial ID: ' . $audiensi->riset_potensial_id);
                return false;
            }
            
            if ($risetPotensial->status_kontrak !== 'dikontak') {
                Log::warning('Audiensi creation attempted for Riset Potensial with invalid status: ' . $risetPotensial->status_kontrak);
                return false;
            }
        });
    }

    /**
     * Get data from Riset Potensial
     */
    public function getDataFromRisetPotensial()
    {
        $risetPotensial = $this->risetPotensial;
        
        if (!$risetPotensial) {
            return null;
        }

        return [
            'program_lsd' => $risetPotensial->program_lsd,
            'kebutuhan' => $risetPotensial->kebutuhan,
            'kontak' => $risetPotensial->kontakRiset->map(function($kontak) {
                return [
                    'nama' => $kontak->nama,
                    'jabatan' => $kontak->jabatan,
                    'email' => $kontak->email,
                    'telepon' => $kontak->telepon
                ];
            })
        ];
    }

    /**
     * Get complete data including both Riset Potensial and Audiensi data
     */
    public function getCompleteData()
    {
        $risetData = $this->getDataFromRisetPotensial();
        
        return array_merge($risetData ?? [], [
            'divisi_instansi' => $this->divisi_instansi,
            'tanggal' => $this->tanggal,
            'jam' => $this->jam,
            'jenis_audiensi' => $this->jenis_audiensi,
            'status_audiensi' => $this->status_audiensi,
            'tempat_audiensi' => $this->tempat_audiensi,
            'link_dokumentasi' => $this->link_dokumentasi,
            'catatan_tambahan' => $this->catatan_tambahan,
        ]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function risetPotensial()
    {
        return $this->belongsTo(RisetPotensial::class, 'riset_potensial_id');
    }

    public function mou()
    {
        return $this->hasOne(LegalitasMoupks::class, 'riset_potensial_id', 'riset_potensial_id');
    }

    public function grupKoordinasi()
    {
        return $this->hasOne(GrupKoordinasi::class, 'riset_potensial_id', 'riset_potensial_id');
    }
}
