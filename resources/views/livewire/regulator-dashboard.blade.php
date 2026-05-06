<div class="space-y-8" x-data>
    <!-- Header with Live Badge -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1
                class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 bg-clip-text text-transparent">
                Compliance Overview
            </h1>
            <p class="text-slate-500 mt-1 text-sm md:text-base">Near‑real‑time monitoring of all regulated web
                applications
            </p>
        </div>
        <div
            class="flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm rounded-full shadow-sm border border-slate-200/60">
            <span class="relative flex h-3 w-3">
                <span
                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
            </span>
            <span class="text-sm font-medium text-slate-600">Live: {{ $livePulse }} reports in last 5 min</span>
        </div>
    </div>

    <!-- AI Insight Panel -->
    <div
        class="relative overflow-hidden bg-gradient-to-br from-indigo-50 via-purple-50 to-white rounded-3xl p-6 border border-indigo-100/60 shadow-lg shadow-indigo-100/30">
        <div
            class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-purple-200/40 to-transparent rounded-full -mr-10 -mt-10">
        </div>
        <div class="flex items-center gap-3 mb-2 relative">
            <div
                class="flex items-center justify-center w-10 h-10 rounded-2xl bg-indigo-600 shadow-md shadow-indigo-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9.663 17h4.674M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-indigo-900">AI Insight</h3>
                @if($topThreat)
                    <p class="text-slate-700 text-sm">Top threat today: <strong
                            class="text-indigo-700">{{ $topThreat['company'] }}</strong> (risk score <span
                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{ $topThreat['score'] }}</span>)
                    </p>
                @else
                    <p class="text-slate-500 text-sm">No high‑risk reports yet. All clear.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div
        class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 flex flex-wrap gap-4 backdrop-blur-sm bg-white/80">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-medium text-slate-600 mb-2 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Time Period
            </label>
            <select wire:model.live="dateRange"
                class="w-full rounded-xl border-slate-200 py-2.5 px-4 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow">
                <option value="week">Last 7 days</option>
                <option value="month">Last 30 days</option>
                <option value="year">Last year</option>
                <option value="all">All time</option>
            </select>
        </div>
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-medium text-slate-600 mb-2 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Company
            </label>
            <select wire:model.live="filterCompany"
                class="w-full rounded-xl border-slate-200 py-2.5 px-4 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow">
                <option value="">All companies</option>
                @foreach($companies as $company)
                    <option value="{{ $company }}">{{ $company }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
        <div
            class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-blue-100 p-5 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div
                class="absolute -right-4 -top-4 w-20 h-20 bg-blue-50 rounded-full opacity-50 group-hover:scale-125 transition-transform">
            </div>
            <div class="flex items-center justify-between mb-3 relative">
                <div
                    class="flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 shadow-md shadow-blue-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <div class="text-3xl font-bold text-blue-600">{{ $stats['total_reports'] }}</div>
            </div>
            <div class="text-sm font-medium text-slate-500">Total Reports</div>
        </div>

        <div
            class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-emerald-100 p-5 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div
                class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-50 rounded-full opacity-50 group-hover:scale-125 transition-transform">
            </div>
            <div class="flex items-center justify-between mb-3 relative">
                <div
                    class="flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-md shadow-emerald-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="text-3xl font-bold text-emerald-600">{{ $stats['avg_risk_score'] }}</div>
            </div>
            <div class="text-sm font-medium text-slate-500">Avg Risk Score</div>
        </div>

        <div
            class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-rose-100 p-5 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div
                class="absolute -right-4 -top-4 w-20 h-20 bg-rose-50 rounded-full opacity-50 group-hover:scale-125 transition-transform">
            </div>
            <div class="flex items-center justify-between mb-3 relative">
                <div
                    class="flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-rose-500 to-rose-600 shadow-md shadow-rose-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <div class="text-3xl font-bold text-rose-600">{{ number_format($stats['total_failed_logins']) }}</div>
            </div>
            <div class="text-sm font-medium text-slate-500">Failed Logins</div>
        </div>

        <div
            class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-amber-100 p-5 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div
                class="absolute -right-4 -top-4 w-20 h-20 bg-amber-50 rounded-full opacity-50 group-hover:scale-125 transition-transform">
            </div>
            <div class="flex items-center justify-between mb-3 relative">
                <div
                    class="flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 shadow-md shadow-amber-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                </div>
                <div class="text-3xl font-bold text-amber-600">{{ $stats['high_risk_companies'] }}</div>
            </div>
            <div class="text-sm font-medium text-slate-500">High Risk IPs</div>
        </div>

        <div
            class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-purple-100 p-5 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
            <div
                class="absolute -right-4 -top-4 w-20 h-20 bg-purple-50 rounded-full opacity-50 group-hover:scale-125 transition-transform">
            </div>
            <div class="flex items-center justify-between mb-3 relative">
                <div
                    class="flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 shadow-md shadow-purple-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div class="text-3xl font-bold text-purple-600">{{ $stats['weak_policy_companies'] }}</div>
            </div>
            <div class="text-sm font-medium text-slate-500">Weak Policy</div>
        </div>
    </div>

    <!-- Chart -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 backdrop-blur-sm">
        <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" />
                </svg>
            </div>
            <h3 class="font-semibold text-slate-800 text-lg">Risk Trend Over Time</h3>
        </div>
        <div class="relative">
            <canvas id="riskChart" class="w-full h-72"></canvas>
        </div>
    </div>

    <!-- Reports Table with polling (every 5 seconds) -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden backdrop-blur-sm">
        <div
            class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <h3 class="font-semibold text-slate-800 text-lg">Submitted Reports</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            Company</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            Date</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            Failed Logins</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            High Risk IPs</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            Avg Risk</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            Weak Policy</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            Retention</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100" wire:poll.5s>
                    @forelse($reports as $report)
                        <tr class="hover:bg-indigo-50/50 transition-colors cursor-pointer group"
                            wire:click="showCompanyDetails('{{ $report->company_name }}')">
                            <td
                                class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-indigo-600 group-hover:text-indigo-800 transition-colors">
                                <span class="flex items-center gap-2">
                                    <span
                                        class="w-2 h-2 rounded-full bg-indigo-400 group-hover:scale-125 transition-transform"></span>
                                    {{ $report->company_name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $report->report_date }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-700">
                                <span class="inline-flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ number_format($report->total_failed_logins) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700">{{ $report->high_risk_ips }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-bold shadow-sm
                                                                {{ $report->avg_risk_score >= 70 ? 'bg-rose-100 text-rose-700 ring-1 ring-rose-200' : ($report->avg_risk_score >= 40 ? 'bg-amber-100 text-amber-700 ring-1 ring-amber-200' : 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200') }}">
                                    {{ $report->avg_risk_score }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($report->weak_password_policy)
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-medium ring-1 ring-rose-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                        </svg>
                                        Yes
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-medium ring-1 ring-emerald-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        No
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700">
                                {{ $report->retention_violations }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-slate-300" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <span class="text-slate-500 font-medium">No reports received yet.</span>
                                    <span class="text-slate-400 text-sm">New submissions will appear here.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-200 bg-gradient-to-r from-slate-50 to-white">
            {{ $reports->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4"
            wire:click.self="$set('showModal', false)" x-transition.opacity>
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl overflow-hidden transform transition-all"
                x-transition.scale.90>
                <div
                    class="px-6 py-4 border-b border-slate-200 bg-gradient-to-r from-indigo-600 to-purple-600 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        {{ $selectedCompany }}
                    </h3>
                    <button wire:click="$set('showModal', false)" class="text-white/80 hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-6">
                    @php
                        $companyReports = App\Models\ReceivedReport::where('company_name', $selectedCompany)->orderBy('report_date', 'desc')->get();
                    @endphp
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <p class="text-xs text-slate-500 font-medium">Total Reports</p>
                            <p class="text-2xl font-bold text-slate-800">{{ $companyReports->count() }}</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <p class="text-xs text-slate-500 font-medium">Avg Risk Score</p>
                            <p class="text-2xl font-bold text-slate-800">
                                {{ round($companyReports->avg('avg_risk_score'), 1) }}
                            </p>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <p class="text-xs text-slate-500 font-medium">Total Failed Logins</p>
                            <p class="text-2xl font-bold text-slate-800">{{ $companyReports->sum('total_failed_logins') }}
                            </p>
                        </div>
                    </div>
                    <div class="max-h-80 overflow-y-auto rounded-xl border border-slate-200">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 sticky top-0">
                        </table>
                        <th class="p-3 text-left font-semibold text-slate-600">Date</th>
                        <th class="p-3 text-left font-semibold text-slate-600">Risk</th>
                        <th class="p-3 text-left font-semibold text-slate-600">Failed Logins</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($companyReports as $r)
                                <tr class="hover:bg-indigo-50/50 transition-colors">
                                    <td class="p-3 text-slate-700">{{ $r->report_date }}</td>
                                    <td class="p-3">
                                        <span
                                            class="px-2.5 py-1 rounded-full text-xs font-bold
                                                                                                        {{ $r->avg_risk_score >= 70 ? 'bg-rose-100 text-rose-700' : ($r->avg_risk_score >= 40 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') }}">
                                            {{ $r->avg_risk_score }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-slate-700">{{ $r->total_failed_logins }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('livewire:init', function () {
                let riskChart;
                function initChart() {
                    const ctx = document.getElementById('riskChart')?.getContext('2d');
                    if (!ctx) return;
                    if (riskChart) riskChart.destroy();
                    const chartData = @json($chartData);
                    riskChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: chartData.labels,
                            datasets: [{
                                label: 'Average Risk Score',
                                data: chartData.scores,
                                borderColor: '#6366f1',
                                backgroundColor: 'rgba(99,102,241,0.08)',
                                borderWidth: 2.5,
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#6366f1',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 7,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                x: { grid: { display: false }, ticks: { color: '#94a3b8' } },
                                y: { grid: { color: '#f1f5f9' }, ticks: { color: '#94a3b8' } }
                            }
                        }
                    });
                }
                initChart();
                Livewire.on('refreshDashboard', initChart);
            });
        </script>
    @endpush
</div>