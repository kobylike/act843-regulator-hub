<?php

namespace App\Livewire;

use App\Models\ReceivedReport;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.regulator')]
class RegulatorDashboard extends Component
{
    use WithPagination;

    public $dateRange = 'month';
    public $filterCompany = '';
    public $showModal = false;
    public $selectedCompany = '';
    public $livePulse = 0;
    public $topThreat = null;

    public function mount()
    {
        $this->updatePulse();
        $this->updateTopThreat();
    }

    public function updatePulse()
    {
        $this->livePulse = $this->getRealTimePulse();
    }

    public function updateTopThreat()
    {
        $highestRisk = ReceivedReport::orderBy('avg_risk_score', 'desc')->first();
        if ($highestRisk) {
            $this->topThreat = [
                'company' => $highestRisk->company_name,
                'score'   => $highestRisk->avg_risk_score,
                'date'    => $highestRisk->report_date,
            ];
        } else {
            $this->topThreat = null;
        }
    }

    public function getReports()
    {
        $query = ReceivedReport::query();

        switch ($this->dateRange) {
            case 'week':
                $query->where('report_date', '>=', Carbon::now()->subWeek());
                break;
            case 'month':
                $query->where('report_date', '>=', Carbon::now()->subMonth());
                break;
            case 'year':
                $query->where('report_date', '>=', Carbon::now()->subYear());
                break;
        }

        if ($this->filterCompany) {
            $query->where('company_name', $this->filterCompany);
        }

        return $query->orderBy('report_date', 'desc')->paginate(20);
    }

    public function getStats()
    {
        $query = ReceivedReport::query();

        if ($this->dateRange !== 'all') {
            $start = match ($this->dateRange) {
                'week'   => Carbon::now()->subWeek(),
                'month'  => Carbon::now()->subMonth(),
                'year'   => Carbon::now()->subYear(),
                default  => null,
            };
            if ($start) $query->where('report_date', '>=', $start);
        }

        if ($this->filterCompany) {
            $query->where('company_name', $this->filterCompany);
        }

        return [
            'total_reports'         => $query->count(),
            'avg_risk_score'        => round($query->avg('avg_risk_score') ?? 0, 1),
            'total_failed_logins'   => $query->sum('total_failed_logins'),
            'high_risk_companies'   => $query->clone()->distinct('company_name')
                ->where('high_risk_ips', '>', 0)
                ->count('company_name'),
            'weak_policy_companies' => $query->clone()->distinct('company_name')
                ->where('weak_password_policy', true)
                ->count('company_name'),
        ];
    }

    public function getCompanies()
    {
        return ReceivedReport::distinct('company_name')->pluck('company_name');
    }

    public function getChartData()
    {
        $query = ReceivedReport::query();

        if ($this->dateRange !== 'all') {
            $start = match ($this->dateRange) {
                'week'   => Carbon::now()->subWeek(),
                'month'  => Carbon::now()->subMonth(),
                'year'   => Carbon::now()->subYear(),
                default  => null,
            };
            if ($start) $query->where('report_date', '>=', $start);
        }
        if ($this->filterCompany) {
            $query->where('company_name', $this->filterCompany);
        }

        $data = $query->orderBy('report_date')
            ->get(['report_date', 'avg_risk_score'])
            ->groupBy(fn($item) => $item->report_date->format('Y-m-d'))
            ->map(fn($group) => round($group->avg('avg_risk_score'), 1));

        return [
            'labels' => $data->keys(),
            'scores' => $data->values(),
        ];
    }

    public function getRealTimePulse()
    {
        return ReceivedReport::where('created_at', '>=', Carbon::now()->subMinutes(5))->count();
    }

    public function showCompanyDetails($companyName)
    {
        $this->selectedCompany = $companyName;
        $this->showModal = true;
    }

    public function render()
    {
        return view('livewire.regulator-dashboard', [
            'reports'   => $this->getReports(),
            'stats'     => $this->getStats(),
            'companies' => $this->getCompanies(),
            'chartData' => $this->getChartData(),
            'livePulse' => $this->getRealTimePulse(),
        ]);
    }
}
