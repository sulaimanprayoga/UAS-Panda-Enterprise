@extends('layouts.admin')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="sp-card sp-report-card">
                <div class="sp-card-inner">
                    <div class="sp-section-title">Daily Report</div>
                    <div class="sp-chart-wrap">
                        <canvas id="chartDaily"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sp-card sp-report-card">
                <div class="sp-card-inner">
                    <div class="sp-section-title">Weekly Report</div>
                    <div class="sp-chart-wrap">
                        <canvas id="chartWeekly"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sp-card sp-report-card">
                <div class="sp-card-inner">
                    <div class="sp-section-title">Monthly Report</div>
                    <div class="sp-chart-wrap">
                        <canvas id="chartMonthly"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        @foreach ($metrics as $m)
            <div class="col-lg-3 col-md-6">
                <div class="sp-card sp-metric-card">
                    <div>
                        <div class="label">{{ $m['label'] }}</div>
                        <div class="value">{{ $m['value'] }}</div>
                    </div>
                    <div class="sp-metric-icon">
                        @if ($m['icon'] === 'clock')
                            <i class="bi bi-clock"></i>
                        @else
                            <i class="bi bi-person"></i>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="sp-card">
        <div class="sp-card-inner">
            <div class="sp-section-title">Average Users Sleep Time</div>
            <div class="sp-chart-wrap line">
                <canvas id="chartAvgSleep"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const charts = @json($charts);

    function barChart(el, labels, female, male){
        const ctx = document.getElementById(el);
        if(!ctx) return;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { label: 'Female', data: female, borderWidth: 0, borderRadius: 8 },
                    { label: 'Male', data: male, borderWidth: 0, borderRadius: 8 },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#fff' } }
                },
                scales: {
                    x: { ticks: { color: 'rgba(255,255,255,.75)' }, grid: { display:false } },
                    y: { ticks: { color: 'rgba(255,255,255,.75)' }, grid: { color:'rgba(255,255,255,.08)' } },
                }
            }
        });
    }

    barChart('chartDaily', charts.daily.labels, charts.daily.female, charts.daily.male);
    barChart('chartWeekly', charts.weekly.labels, charts.weekly.female, charts.weekly.male);
    barChart('chartMonthly', charts.monthly.labels, charts.monthly.female, charts.monthly.male);

    (function(){
        const ctx = document.getElementById('chartAvgSleep');
        if(!ctx) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: charts.avg_sleep.labels,
                datasets: [
                    { label: 'Female', data: charts.avg_sleep.female, tension: .35, pointRadius: 0, borderWidth: 2 },
                    { label: 'Male', data: charts.avg_sleep.male, tension: .35, pointRadius: 0, borderWidth: 2 },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#fff' } }
                },
                scales: {
                    x: { ticks: { color: 'rgba(255,255,255,.75)' }, grid: { display:false } },
                    y: { ticks: { color: 'rgba(255,255,255,.75)' }, grid: { color:'rgba(255,255,255,.08)' } },
                }
            }
        });
    })();
</script>
@endpush
