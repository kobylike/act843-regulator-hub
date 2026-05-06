<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReceivedReport;
use App\Models\Company;
use App\Events\NewReportReceived;
use Illuminate\Http\Request;

class ComplianceReportController extends Controller
{
    public function store(Request $request)
    {
        $apiKey = $request->bearerToken();
        if (!$apiKey) {
            return response()->json(['message' => 'API key missing'], 401);
        }

        $company = Company::where('api_key', $apiKey)->first();
        if (!$company) {
            return response()->json(['message' => 'Invalid API key'], 401);
        }

        $validated = $request->validate([
            'report_date' => 'required|date',
            'total_failed_logins' => 'required|integer',
            'high_risk_ips' => 'required|integer',
            'avg_risk_score' => 'required|numeric|min:0|max:100',
            'weak_password_policy' => 'required|boolean',
            'retention_violations' => 'required|integer',
            'extra_metrics' => 'sometimes|array',
        ]);

        $report = ReceivedReport::create([
            'company_name' => $company->name,
            'company_id' => $company->id,
            'report_date' => $validated['report_date'],
            'total_failed_logins' => $validated['total_failed_logins'],
            'high_risk_ips' => $validated['high_risk_ips'],
            'avg_risk_score' => $validated['avg_risk_score'],
            'weak_password_policy' => $validated['weak_password_policy'],
            'retention_violations' => $validated['retention_violations'],
            'extra_metrics' => $validated['extra_metrics'] ?? null,
        ]);

        broadcast(new NewReportReceived($report->id));

        return response()->json(['message' => 'Report received', 'id' => $report->id], 201);
    }
}
