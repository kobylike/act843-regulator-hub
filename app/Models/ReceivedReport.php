<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceivedReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'company_id',
        'report_date',
        'total_failed_logins',
        'high_risk_ips',
        'avg_risk_score',
        'weak_password_policy',
        'retention_violations',
        'extra_metrics',
    ];

    protected $casts = [
        'report_date' => 'date',
        'extra_metrics' => 'array',
        'weak_password_policy' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
