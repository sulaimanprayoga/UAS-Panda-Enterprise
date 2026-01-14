@extends('layouts.admin')

@section('content')
    <div class="sp-page-title">Jurnal Tidur Report</div>

    <div class="sp-journal-wrapper">
        <div class="d-flex justify-content-end mb-4">
            <select class="form-select sp-dropdown" style="max-width:220px;"
                    onchange="window.location.href='{{ url('/admin/journal') }}/' + this.value;">
                <option value="daily" {{ $type === 'daily' ? 'selected' : '' }}>Daily</option>
                <option value="weekly" {{ $type === 'weekly' ? 'selected' : '' }}>Weekly</option>
                <option value="monthly" {{ $type === 'monthly' ? 'selected' : '' }}>Monthly</option>
            </select>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                @if ($type === 'daily')
                    @for ($i=0; $i<3; $i++)
                        <div class="sp-card mb-4">
                            <div class="sp-card-inner">
                                <div class="text-center" style="font-weight:700; opacity:.9;">12 Agustus 2023</div>
                                <div class="d-flex justify-content-between mt-3">
                                    <div>
                                        <div style="opacity:.75; font-size:13px;">User</div>
                                        <div style="font-size:18px; font-weight:800;">1000</div>
                                    </div>
                                    <div>
                                        <div style="opacity:.75; font-size:13px;">Avarage Durasi tidur</div>
                                        <div style="font-size:14px; font-weight:700;">7 jam 2 menit</div>
                                    </div>
                                    <div>
                                        <div style="opacity:.75; font-size:13px;">Avarage Waktu tidur</div>
                                        <div style="font-size:14px; font-weight:700;">21:30 - 06:10</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endfor
                @elseif ($type === 'weekly')
                    <div class="sp-card mb-4">
                        <div class="sp-card-inner">
                            <div class="text-center" style="font-weight:700; opacity:.9;">1 Juni - 7 Juni 2023</div>

                            <div class="d-flex justify-content-between mt-3">
                                <div>
                                    <div style="opacity:.75; font-size:13px;">User</div>
                                    <div style="font-size:18px; font-weight:800;">4000</div>
                                </div>
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Average Durasi tidur</div>
                                    <div style="font-size:14px; font-weight:700;">8 jam 2 menit</div>
                                </div>
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Total Durasi tidur</div>
                                    <div style="font-size:14px; font-weight:700;">60 jam 51 menit</div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-3">
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Average Mulai tidur</div>
                                    <div style="font-size:14px; font-weight:700;">21:08</div>
                                </div>
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Average Bangun tidur</div>
                                    <div style="font-size:14px; font-weight:700;">06:30</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="sp-card mb-4">
                        <div class="sp-card-inner">
                            <div class="text-center" style="font-weight:700; opacity:.9;">Juni 2023</div>

                            <div class="d-flex justify-content-between mt-3">
                                <div>
                                    <div style="opacity:.75; font-size:13px;">User</div>
                                    <div style="font-size:18px; font-weight:800;">5000</div>
                                </div>
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Average Durasi tidur</div>
                                    <div style="font-size:14px; font-weight:700;">8 jam 2 menit</div>
                                </div>
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Total Durasi tidur</div>
                                    <div style="font-size:14px; font-weight:700;">60 jam 51 menit</div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-3">
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Average Mulai tidur</div>
                                    <div style="font-size:14px; font-weight:700;">21:58</div>
                                </div>
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Average Bangun tidur</div>
                                    <div style="font-size:14px; font-weight:700;">07:10</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="sp-card mb-4">
                        <div class="sp-card-inner">
                            <div class="text-center" style="font-weight:700; opacity:.9;">Mei 2023</div>

                            <div class="d-flex justify-content-between mt-3">
                                <div>
                                    <div style="opacity:.75; font-size:13px;">User</div>
                                    <div style="font-size:18px; font-weight:800;">8000</div>
                                </div>
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Average Durasi tidur</div>
                                    <div style="font-size:14px; font-weight:700;">7 jam 35 menit</div>
                                </div>
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Total Durasi tidur</div>
                                    <div style="font-size:14px; font-weight:700;">63 jam 18 menit</div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-3">
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Average Mulai tidur</div>
                                    <div style="font-size:14px; font-weight:700;">22:48</div>
                                </div>
                                <div>
                                    <div style="opacity:.75; font-size:13px;">Average Bangun tidur</div>
                                    <div style="font-size:14px; font-weight:700;">06:40</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-8">
                <div class="sp-card">
                    <div class="sp-card-inner">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div style="font-size:38px; font-weight:800; opacity:.95;">Users</div>
                            </div>
                            <select class="form-select sp-dropdown" style="max-width:220px;" disabled>
                                <option selected>
                                    @if ($type === 'daily')
                                        12 Agustus 2023
                                    @elseif ($type === 'weekly')
                                        1 Juni - 7 Juni 2023
                                    @else
                                        Juni 2023
                                    @endif
                                </option>
                            </select>
                        </div>

                        <div class="sp-chart-wrap tall mt-3">
                            <canvas id="journalChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const type = @json($type);
    const chart = @json($chart);

    const ctx = document.getElementById('journalChart');
    if (ctx) {
        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: 'rgba(255,255,255,.75)' }, grid: { display:false } },
                y: { ticks: { color: 'rgba(255,255,255,.75)' }, grid: { color:'rgba(255,255,255,.08)' } },
            }
        };

        if (type === 'daily') {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chart.labels,
                    datasets: [{
                        data: chart.data,
                        tension: .25,
                        borderWidth: 3,
                        pointRadius: 3,
                    }]
                },
                options: commonOptions
            });
        } else {
            // weekly / monthly bar chart
            const colors = chart.data.map((_, i) => (type === 'weekly' && chart.labels[i] === 'Wed') ? '#E85159' : '#7B4B63');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chart.labels,
                    datasets: [{
                        data: chart.data,
                        borderWidth: 0,
                        borderRadius: 10,
                        backgroundColor: colors,
                    }]
                },
                options: commonOptions
            });
        }
    }
</script>
@endpush
