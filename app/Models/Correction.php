<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Correction extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
                'family',
                'birth_date',
                'national_code',
                'exam_level',
                'exam_type',
                ];
}
