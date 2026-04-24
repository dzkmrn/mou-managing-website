<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SatisfactionSurvey extends Model
{
    protected $guarded = [];
    
    public function answers()
    {
        return $this->hasMany(SurveyAnswer::class, 'survey_id');
    }
}
