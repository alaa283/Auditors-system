<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FindingAdded extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_auditor',
        'id_sub_category',
        'id_issue',
        'start_date',
        'end_date',
        'id_industry',
        'code',
    ];
}
