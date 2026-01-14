<?php $__env->startSection('content'); ?>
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
        <?php $__currentLoopData = $metrics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-md-6">
                <div class="sp-card sp-metric-card">
                    <div>
                        <div class="label"><?php echo e($m['label']); ?></div>
                        <div class="value"><?php echo e($m['value']); ?></div>
                    </div>
                    <div class="sp-metric-icon">
                        <?php if($m['icon'] === 'clock'): ?>
                            <i class="bi bi-clock"></i>
                        <?php else: ?>
                            <i class="bi bi-person"></i>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="sp-card">
        <div class="sp-card-inner">
            <div class="sp-section-title">Average Users Sleep Time</div>
            <div class="sp-chart-wrap line">
                <canvas id="chartAvgSleep"></canvas>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const charts = <?php echo json_encode($charts, 15, 512) ?>;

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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\panda5\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>