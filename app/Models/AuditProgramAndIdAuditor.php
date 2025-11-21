<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditProgramAndIdAuditor extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_auditor',
        'id_audit_program',
        'lead_auditor',
    ];
}
