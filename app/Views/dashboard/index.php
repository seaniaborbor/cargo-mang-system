<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #2c3e50;
    }
    .stat-label {
        font-size: 13px;
        color: #6c757d;
        margin-top: 5px;
    }
    .stat-change {
        font-size: 12px;
        margin-top: 8px;
    }
    .change-up { color: #28a745; }
    .change-down { color: #dc3545; }
    
    .section-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid #e9ecef;
    }
    .section-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f0f0f0;
    }
    .section-title i {
        margin-right: 8px;
        color: #667eea;
    }
    
    .activity-item {
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .activity-item:last-child {
        border-bottom: none;
    }
    .activity-icon {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    
    .status-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-LOADING { background: #fff3e0; color: #ff9800; }
    .status-INTRANSIT { background: #e3f2fd; color: #2196f3; }
    .status-ARRIVED { background: #e8f5e9; color: #4caf50; }
    
    @media (max-width: 768px) {
        .stat-value { font-size: 22px; }
    }

    /* Stats Cards - Equal Height */
    .stats-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        overflow: hidden;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border-color: #e0e7ff;
    }

    .stats-card-header {
        padding: 18px 20px;
        background: #fafbff;
        border-bottom: 1px solid #eef2f6;
        font-weight: 600;
        font-size: 15px;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .stats-card-header .header-icon {
        width: 32px;
        height: 32px;
        background: #667eea;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .stats-card-header .header-icon i {
        color: white;
        font-size: 16px;
        margin: 0;
    }
    .stats-card-header i:not(.header-icon i) {
        margin-right: 8px;
        color: #667eea;
    }

    .stats-card-body {
        padding: 20px;
        flex: 1;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        text-align: center;
    }

    .stats-item {
        text-align: center;
    }

    .stats-value {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.2;
        margin-bottom: 8px;
    }

    .stats-label {
        font-size: 11px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }
    .stats-label i {
        font-size: 11px;
    }

    .stats-card-footer {
        padding: 14px 20px;
        background: #f8fafc;
        border-top: 1px solid #eef2f6;
    }

    .footer-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: #475569;
    }
    .footer-row i {
        margin-right: 6px;
        font-size: 12px;
    }
    .footer-row + .footer-row {
        margin-top: 8px;
    }

    .text-warning { color: #f59e0b; }
    .text-success { color: #10b981; }
    .text-danger { color: #ef4444; }
    .text-info { color: #3b82f6; }
    .text-secondary { color: #64748b; }
    .text-primary { color: #667eea; }

    @media (max-width: 768px) {
        .stats-grid {
            gap: 12px;
        }
        .stats-value {
            font-size: 22px;
        }
        .stats-card-header {
            padding: 14px 16px;
        }
        .stats-card-body {
            padding: 16px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-speedometer2"></i> Dashboard</h2>
        <p class="text-muted mb-0">Welcome back, <?= session()->get('username') ?>! Real-time business overview</p>
    </div>
    <div>
        <span class="badge bg-info" id="liveTime">
            <i class="bi bi-calendar"></i> <?= date('l, F d, Y') ?>
        </span>
    </div>
</div>

<!-- Financial Stats Row -->
<div class="row">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">$<?= number_format($totalRevenue, 0) ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">$<?= number_format($revenueThisMonth, 0) ?></div>
                    <div class="stat-label">This Month</div>
                    <?php if($revenueChange != 0): ?>
                    <div class="stat-change <?= $revenueChange > 0 ? 'change-up' : 'change-down' ?>">
                        <i class="bi bi-arrow-<?= $revenueChange > 0 ? 'up' : 'down' ?>"></i> <?= abs($revenueChange) ?>% vs last month
                    </div>
                    <?php endif; ?>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-calendar-month"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">$<?= number_format($revenueToday, 0) ?></div>
                    <div class="stat-label">Today</div>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-sun"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">$<?= number_format($totalOutstanding, 0) ?></div>
                    <div class="stat-label">Outstanding</div>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Second Financial Row -->
<div class="row">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">$<?= number_format($avgPayment, 2) ?></div>
                    <div class="stat-label">Avg Payment</div>
                </div>
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-calculator"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">$<?= number_format($largestPayment, 0) ?></div>
                    <div class="stat-label">Largest Payment</div>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-trophy"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $totalPayments ?></div>
                    <div class="stat-label">Total Transactions</div>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">$<?= number_format($totalCargoValue, 0) ?></div>
                    <div class="stat-label">Cargo Value</div>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Container & Cargo Stats Row - Equal Height Cards -->
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="stats-card h-100">
            <div class="stats-card-header">
                <div class="header-icon">
                    <i class="bi bi-box"></i>
                </div>
                <span>Containers</span>
            </div>
            <div class="stats-card-body">
                <div class="stats-grid">
                    <div class="stats-item">
                        <div class="stats-value"><?= $totalContainers ?></div>
                        <div class="stats-label">
                            <i class="bi bi-database"></i> Total
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-value text-warning"><?= $activeContainers ?></div>
                        <div class="stats-label">
                            <i class="bi bi-play-circle"></i> Active
                        </div>
                    </div>
                </div>
                <div class="stats-grid mt-4">
                    <div class="stats-item">
                        <div class="stats-value text-info"><?= $containersInTransit ?></div>
                        <div class="stats-label">
                            <i class="bi bi-truck"></i> In Transit
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-value text-success"><?= $containersArrived ?></div>
                        <div class="stats-label">
                            <i class="bi bi-flag"></i> Arrived
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-value text-secondary"><?= $containersDelivered ?></div>
                        <div class="stats-label">
                            <i class="bi bi-check2-circle"></i> Delivered
                        </div>
                    </div>
                </div>
            </div>
            <div class="stats-card-footer">
                <div class="footer-row">
                    <span><i class="bi bi-calendar-week"></i> Arriving Soon</span>
                    <strong class="text-warning"><?= $arrivingSoon ?></strong>
                </div>
                <div class="footer-row">
                    <span><i class="bi bi-exclamation-triangle"></i> Overdue</span>
                    <strong class="text-danger"><?= $overdueContainers ?></strong>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="stats-card h-100">
            <div class="stats-card-header">
                <div class="header-icon">
                    <i class="bi bi-truck"></i>
                </div>
                <span>Cargo Status</span>
            </div>
            <div class="stats-card-body">
                <div class="stats-grid">
                    <div class="stats-item">
                        <div class="stats-value"><?= $totalCargo ?></div>
                        <div class="stats-label">
                            <i class="bi bi-boxes"></i> Total Items
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-value text-warning"><?= $pendingCargo ?></div>
                        <div class="stats-label">
                            <i class="bi bi-clock"></i> Pending
                        </div>
                    </div>
                </div>
                <div class="stats-grid mt-4">
                    <div class="stats-item">
                        <div class="stats-value text-info"><?= $shippedCargo ?></div>
                        <div class="stats-label">
                            <i class="bi bi-send"></i> Shipped
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-value text-success"><?= $receivedCargo ?></div>
                        <div class="stats-label">
                            <i class="bi bi-check2-all"></i> Received
                        </div>
                    </div>
                </div>
            </div>
            <div class="stats-card-footer">
                <div class="footer-row">
                    <span><i class="bi bi-graph-up"></i> Completion Rate</span>
                    <strong class="text-success">
                        <?= $totalCargo > 0 ? round(($receivedCargo / $totalCargo) * 100, 1) : 0 ?>%
                    </strong>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="stats-card h-100">
            <div class="stats-card-header">
                <div class="header-icon">
                    <i class="bi bi-people"></i>
                </div>
                <span>Customers</span>
            </div>
            <div class="stats-card-body">
                <div class="stats-grid">
                    <div class="stats-item">
                        <div class="stats-value"><?= $totalCustomers ?></div>
                        <div class="stats-label">
                            <i class="bi bi-person"></i> Total
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-value text-danger"><?= $customersWithBalance ?></div>
                        <div class="stats-label">
                            <i class="bi bi-exclamation-circle"></i> With Balance
                        </div>
                    </div>
                </div>
                <div class="stats-grid mt-4">
                    <div class="stats-item">
                        <div class="stats-value text-success"><?= $customersFullyPaid ?></div>
                        <div class="stats-label">
                            <i class="bi bi-check-circle"></i> Fully Paid
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-value text-info">
                            <?= $totalCustomers > 0 ? round(($customersFullyPaid / $totalCustomers) * 100, 1) : 0 ?>%
                        </div>
                        <div class="stats-label">
                            <i class="bi bi-percent"></i> Paid Rate
                        </div>
                    </div>
                </div>
            </div>
            <div class="stats-card-footer">
                <div class="footer-row">
                    <span><i class="bi bi-currency-dollar"></i> Outstanding Amount</span>
                    <strong class="text-danger">$<?= number_format($totalOutstanding, 0) ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Revenue Chart -->
<div class="section-card">
    <div class="section-title d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-graph-up"></i> Revenue Trend
        </div>
        <div>
            <span class="badge bg-secondary">
                <i class="bi bi-calendar"></i> 
                <?= $chartType == 'daily' ? 'Daily View' : 'Monthly View' ?>
            </span>
        </div>
    </div>
    <canvas id="revenueChart" height="80"></canvas>
    <div class="text-muted small mt-2 text-center">
        <i class="bi bi-info-circle"></i> 
        <?= $chartType == 'daily' ? 'Showing daily revenue for the last 30 days' : 'Showing monthly revenue for the last 12 months' ?>
    </div>
</div>

<!-- Recent Activity & Payments -->
<div class="row">
    <div class="col-md-6">
        <div class="section-card">
            <div class="section-title">
                <i class="bi bi-clock-history"></i> Recent Activity
            </div>
            <?php if(!empty($recentActivities) && count($recentActivities) > 0): ?>
                <?php foreach($recentActivities as $activity): ?>
                <div class="activity-item d-flex align-items-center">
                    <div class="activity-icon bg-light me-3">
                        <i class="bi bi-activity text-primary"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold"><?= $activity['action'] ?></div>
                        <div class="small text-muted"><?= $activity['username'] ?? 'System' ?> • <?= $activity['details'] ?? '' ?></div>
                    </div>
                    <div class="small text-muted"><?= date('H:i', strtotime($activity['created_at'])) ?></div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center text-muted py-4">No recent activity</div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="section-card">
            <div class="section-title">
                <i class="bi bi-receipt"></i> Recent Payments
            </div>
            <?php if(!empty($recentPayments) && count($recentPayments) > 0): ?>
                <?php foreach($recentPayments as $payment): ?>
                <div class="activity-item d-flex align-items-center">
                    <div class="activity-icon bg-light me-3">
                        <i class="bi bi-cash-stack text-success"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">$<?= number_format($payment['amount_paid'], 2) ?></div>
                        <div class="small text-muted"><?= $payment['customer_name'] ?> • <?= $payment['cargo_no'] ?? 'N/A' ?></div>
                    </div>
                    <div class="small text-muted"><?= date('d M', strtotime($payment['payment_date'])) ?></div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center text-muted py-4">No recent payments</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Containers -->
<div class="section-card">
    <div class="section-title">
        <i class="bi bi-box"></i> Recent Containers
    </div>
    <div class="table-responsive">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Container No</th>
                    <th>Consignee</th>
                    <th>Loading Date</th>
                    <th>ETA</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($recentContainers) && count($recentContainers) > 0): ?>
                    <?php foreach($recentContainers as $container): ?>
                    <tr>
                        <td><strong><?= $container['container_no'] ?></strong></td>
                        <td><?= substr($container['consignee_name'], 0, 25) ?>…</a>
                        <td><?= date('d M Y', strtotime($container['loading_date'])) ?></a>
                        <td><?= date('d M Y', strtotime($container['eta'])) ?></a>
                        <td>
                            <span class="status-badge status-<?= str_replace(' ', '', $container['status']) ?>">
                                <?= $container['status'] ?>
                            </span>
                        </a>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No containers found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Revenue Chart
const ctx1 = document.getElementById('revenueChart').getContext('2d');
let revenueChart = new Chart(ctx1, {
    type: 'line',
    data: {
        labels: <?= $chartPeriods ?>,
        datasets: [{
            label: 'Revenue (USD)',
            data: <?= $chartRevenues ?>,
            borderColor: '#667eea',
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { position: 'top' },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Revenue: $' + context.raw.toLocaleString();
                    }
                }
            }
        },
        scales: {
            x: {
                title: {
                    display: true,
                    text: '<?= $xAxisLabel ?>',
                    color: '#6c757d',
                    font: { size: 11 }
                }
            },
            y: {
                title: {
                    display: true,
                    text: 'Revenue (USD)',
                    color: '#6c757d',
                    font: { size: 11 }
                },
                ticks: {
                    callback: function(value) {
                        return '$' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Update live time
function updateLiveTime() {
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('liveTime').innerHTML = '<i class="bi bi-calendar"></i> ' + now.toLocaleDateString(undefined, options);
}

// Auto-refresh page every 15 seconds
let refreshInterval = setInterval(function() {
    location.reload();
}, 15000);

// Optional: Add a countdown indicator
let secondsLeft = 15;
const countdownInterval = setInterval(function() {
    secondsLeft--;
    const refreshIndicator = document.getElementById('refreshIndicator');
    if (refreshIndicator) {
        refreshIndicator.textContent = `Auto-refresh in ${secondsLeft}s`;
    }
    if (secondsLeft <= 0) {
        secondsLeft = 15;
    }
}, 1000);

// Update live time every minute
setInterval(updateLiveTime, 60000);
updateLiveTime();

function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
</script>
<?= $this->endSection() ?>