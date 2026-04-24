<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalisisProgram extends Model
{
    use HasFactory;

    protected $guarded = [
        'id',
    ];

    public function risetPotensial()
    {
        return $this->belongsTo(RisetPotensial::class, 'id_riset_potensials');
    }
}
