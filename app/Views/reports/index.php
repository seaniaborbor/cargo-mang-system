<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Reports Dashboard<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .filter-section {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        border: 1px solid #e9ecef;
    }
    .filter-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 16px;
        color: #2c3e50;
    }
    .filter-title i {
        margin-right: 8px;
        color: #667eea;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        border: 1px solid #e9ecef;
        transition: transform 0.2s;
        margin-bottom: 20px;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .stat-value {
        font-size: 28px;
        font-weight: 700;
    }
    .stat-label {
        font-size: 12px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    /* Navigation Cards */
    .nav-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: block;
        margin-bottom: 20px;
    }
    .nav-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        border-color: #667eea;
    }
    .nav-icon {
        font-size: 40px;
        margin-bottom: 15px;
        display: inline-block;
    }
    .nav-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #2c3e50;
    }
    .nav-desc {
        font-size: 12px;
        color: #6c757d;
    }
    
    .report-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #e9ecef;
        margin-bottom: 24px;
    }
    .report-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f0f0f0;
    }
    .report-title i {
        margin-right: 8px;
        color: #667eea;
    }
    
    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-LOADING { background: #fff3e0; color: #ff9800; }
    .status-INTRANSIT { background: #e3f2fd; color: #2196f3; }
    .status-ARRIVED { background: #e8f5e9; color: #4caf50; }
    .status-DELIVERED { background: #e0f2f1; color: #009688; }
    .status-DEPARTED { background: #f3e5f5; color: #9c27b0; }
    
    .clear-filter {
        cursor: pointer;
        font-size: 12px;
    }
    .clear-filter:hover {
        text-decoration: underline;
    }
    
    .data-table thead th {
        background: #f8f9fa;
        font-weight: 600;
        font-size: 12px;
        padding: 12px;
    }
    .data-table tbody td {
        padding: 10px 12px;
        vertical-align: middle;
    }
    
    .btn-outline-clean {
        background: transparent;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 4px 8px;
        transition: all 0.2s;
    }
    .btn-outline-clean:hover {
        background: #f8f9fa;
        border-color: #667eea;
    }
    
    /* Quick Stats Row */
    .quick-stats {
        margin: 20px 0;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-graph-up"></i> Reports Dashboard</h2>
        <p class="text-muted mb-0">Business insights and analytics with advanced filtering</p>
    </div>
</div>

<!-- Advanced Filter Section -->
<div class="filter-section">
    <div class="filter-title">
        <i class="bi bi-funnel"></i> Advanced Filters
    </div>
    <form id="reportFilters" method="get" action="<?= base_url('reports') ?>">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label small">Date From</label>
                <input type="date" name="date_from" id="date_from" class="form-control" value="<?= $dateFrom ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Date To</label>
                <input type="date" name="date_to" id="date_to" class="form-control" value="<?= $dateTo ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Quick Date</label>
                <select id="quickDate" class="form-select">
                    <option value="">-- Select --</option>
                    <option value="today">Today</option>
                    <option value="yesterday">Yesterday</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                    <option value="quarter">This Quarter</option>
                    <option value="year">This Year</option>
                    <option value="last_month">Last Month</option>
                    <option value="last_year">Last Year</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Container Status</label>
                <select name="container_status" id="container_status" class="form-select">
                    <option value="all" <?= ($selectedContainerStatus ?? '') == 'all' ? 'selected' : '' ?>>All Status</option>
                    <option value="LOADING" <?= ($selectedContainerStatus ?? '') == 'LOADING' ? 'selected' : '' ?>>Loading</option>
                    <option value="IN TRANSIT" <?= ($selectedContainerStatus ?? '') == 'IN TRANSIT' ? 'selected' : '' ?>>In Transit</option>
                    <option value="ARRIVED" <?= ($selectedContainerStatus ?? '') == 'ARRIVED' ? 'selected' : '' ?>>Arrived</option>
                    <option value="DELIVERED" <?= ($selectedContainerStatus ?? '') == 'DELIVERED' ? 'selected' : '' ?>>Delivered</option>
                    <option value="DEPARTED" <?= ($selectedContainerStatus ?? '') == 'DEPARTED' ? 'selected' : '' ?>>Departed</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Customer</label>
                <select name="customer_id" id="customer_id" class="form-select">
                    <option value="all" <?= ($selectedCustomerId ?? '') == 'all' ? 'selected' : '' ?>>All Customers</option>
                    <?php foreach($allCustomers as $cust): ?>
                    <option value="<?= $cust['id'] ?>" <?= ($selectedCustomerId ?? '') == $cust['id'] ? 'selected' : '' ?>><?= $cust['customer_name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Payment Method</label>
                <select name="payment_method" id="payment_method" class="form-select">
                    <option value="all" <?= ($selectedPaymentMethod ?? '') == 'all' ? 'selected' : '' ?>>All Methods</option>
                    <option value="CASH" <?= ($selectedPaymentMethod ?? '') == 'CASH' ? 'selected' : '' ?>>Cash</option>
                    <option value="BANK TRANSFER" <?= ($selectedPaymentMethod ?? '') == 'BANK TRANSFER' ? 'selected' : '' ?>>Bank Transfer</option>
                    <option value="CHECK" <?= ($selectedPaymentMethod ?? '') == 'CHECK' ? 'selected' : '' ?>>Check</option>
                    <option value="MOBILE MONEY" <?= ($selectedPaymentMethod ?? '') == 'MOBILE MONEY' ? 'selected' : '' ?>>Mobile Money</option>
                </select>
            </div>
        </div>
        
        <div class="row mt-3">
            <div class="col-md-12 text-end">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-search"></i> Apply Filters
                </button>
                <button type="button" id="resetFilters" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-repeat"></i> Reset
                </button>
            </div>
        </div>
    </form>
</div>

<!-- ============================================ -->
<!-- FANCY NAVIGATION CARDS - Quick Access Links -->
<!-- ============================================ -->
<div class="row mb-4">
    <div class="col-md-3 col-6">
        <a href="<?= base_url('reports/containers') ?>" class="nav-card">
            <div class="nav-icon text-primary">
                <i class="bi bi-box"></i>
            </div>
            <div class="nav-title">Container Report</div>
            <div class="nav-desc">View all containers with status</div>
        </a>
    </div>
    <div class="col-md-3 col-6">
        <a href="<?= base_url('reports/customers') ?>" class="nav-card">
            <div class="nav-icon text-info">
                <i class="bi bi-people"></i>
            </div>
            <div class="nav-title">Customer Report</div>
            <div class="nav-desc">Outstanding balances & details</div>
        </a>
    </div>
    <div class="col-md-3 col-6">
        <a href="<?= base_url('reports/revenue') ?>" class="nav-card">
            <div class="nav-icon text-success">
                <i class="bi bi-currency-dollar"></i>
            </div>
            <div class="nav-title">Revenue Report</div>
            <div class="nav-desc">Track revenue by period</div>
        </a>
    </div>
    <div class="col-md-3 col-6">
        <a href="<?= base_url('reports/payments') ?>" class="nav-card">
            <div class="nav-icon text-warning">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="nav-title">Payment Report</div>
            <div class="nav-desc">Detailed payment history</div>
        </a>
    </div>
</div>

<!-- Summary Stats Row - Updates with Filters -->
<div class="row mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-value text-primary"><?= $totalContainers ?? 0 ?></div>
            <div class="stat-label">Total Containers</div>
            <?php if(isset($selectedContainerStatus) && $selectedContainerStatus != 'all' && $selectedContainerStatus != ''): ?>
            <small class="text-muted d-block">Status: <?= $selectedContainerStatus ?></small>
            <?php else: ?>
            <small class="text-muted d-block">All statuses</small>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-value text-info"><?= $totalCustomers ?? 0 ?></div>
            <div class="stat-label">Active Customers</div>
            <small class="text-muted d-block"><?= $dateRangeText ?? 'All Time' ?></small>
            <?php if(isset($selectedPaymentMethod) && $selectedPaymentMethod != 'all' && $selectedPaymentMethod != ''): ?>
            <small class="text-muted d-block">Method: <?= $selectedPaymentMethod ?></small>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-value text-warning"><?= $totalCargo ?? 0 ?></div>
            <div class="stat-label">Total Cargo Items</div>
            <?php if(isset($selectedContainerStatus) && $selectedContainerStatus != 'all' && $selectedContainerStatus != ''): ?>
            <small class="text-muted d-block">In <?= $selectedContainerStatus ?> containers</small>
            <?php else: ?>
            <small class="text-muted d-block">All containers</small>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-value text-success">$<?= number_format($totalRevenue ?? 0, 2) ?></div>
            <div class="stat-label">Total Revenue</div>
            <small class="text-muted d-block"><?= $dateRangeText ?? 'All Time' ?></small>
            <?php if(isset($selectedPaymentMethod) && $selectedPaymentMethod != 'all' && $selectedPaymentMethod != ''): ?>
            <small class="text-muted d-block">Method: <?= $selectedPaymentMethod ?></small>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Payments Table -->
<div class="report-card">
    <div class="report-title d-flex justify-content-between align-items-center">
        <span><i class="bi bi-receipt"></i> Payment Transactions</span>
        <a href="<?= base_url('reports/payments') ?>" class="btn btn-sm btn-outline-primary">View Detailed Report</a>
    </div>
    <div class="table-responsive">
        <table class="table data-table" id="paymentsTable">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Receipt No</th>
                    <th>Customer</th>
                    <th>Cargo No</th>
                    <th>Container</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Reference</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recentPayments as $payment): ?>
                <tr>
                    <td><?= date('d M Y', strtotime($payment['payment_date'])) ?></a>
                    <td><strong>#<?= $payment['id'] ?></strong></a>
                    <td><?= $payment['customer_name'] ?></a>
                    <td><?= $payment['cargo_no'] ?? '-' ?></a>
                    <td><?= $payment['container_no'] ?? '-' ?></a>
                    <td><strong class="text-success">$<?= number_format($payment['amount_paid'], 2) ?></strong></a>
                    <td><?= $payment['payment_method'] ?></a>
                    <td><?= $payment['reference_no'] ?? '-' ?></a>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($recentPayments)): ?>
                <tr><td colspan="8" class="text-center">No transactions found for selected filters</a></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Report Export Links -->
<div class="row mt-2">
    <div class="col-md-12">
        <div class="report-card">
            <div class="report-title">
                <i class="bi bi-download"></i> Export Reports
            </div>
            <div class="row">
                <div class="col-md-3 col-6 mb-2">
                    <a href="<?= base_url('reports/export/payments') ?>" class="btn btn-outline-success w-100">
                        <i class="bi bi-file-excel"></i> Export Payments
                    </a>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <a href="<?= base_url('reports/export/customers') ?>" class="btn btn-outline-info w-100">
                        <i class="bi bi-file-excel"></i> Export Customers
                    </a>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <a href="<?= base_url('reports/export/containers') ?>" class="btn btn-outline-warning w-100">
                        <i class="bi bi-file-excel"></i> Export Containers
                    </a>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <a href="<?= base_url('reports/export/cargo') ?>" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-file-excel"></i> Export Cargo
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#paymentsTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 10,
        responsive: true,
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries"
        }
    });
    
    // Quick Date Shortcut
    $('#quickDate').change(function() {
        var val = $(this).val();
        var today = new Date();
        var from = '', to = '';
        
        today.setHours(0, 0, 0, 0);
        
        if (val === 'today') {
            from = to = formatDate(today);
        } else if (val === 'yesterday') {
            var yesterday = new Date(today);
            yesterday.setDate(today.getDate() - 1);
            from = to = formatDate(yesterday);
        } else if (val === 'week') {
            var weekAgo = new Date(today);
            weekAgo.setDate(today.getDate() - 7);
            from = formatDate(weekAgo);
            to = formatDate(today);
        } else if (val === 'month') {
            var monthStart = new Date(today.getFullYear(), today.getMonth(), 1);
            from = formatDate(monthStart);
            to = formatDate(today);
        } else if (val === 'quarter') {
            var quarterStart = new Date(today.getFullYear(), Math.floor(today.getMonth() / 3) * 3, 1);
            from = formatDate(quarterStart);
            to = formatDate(today);
        } else if (val === 'year') {
            var yearStart = new Date(today.getFullYear(), 0, 1);
            from = formatDate(yearStart);
            to = formatDate(today);
        } else if (val === 'last_month') {
            var lastMonthStart = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            var lastMonthEnd = new Date(today.getFullYear(), today.getMonth(), 0);
            from = formatDate(lastMonthStart);
            to = formatDate(lastMonthEnd);
        } else if (val === 'last_year') {
            var lastYearStart = new Date(today.getFullYear() - 1, 0, 1);
            var lastYearEnd = new Date(today.getFullYear() - 1, 11, 31);
            from = formatDate(lastYearStart);
            to = formatDate(lastYearEnd);
        }
        
        if (from) $('#date_from').val(from);
        if (to) $('#date_to').val(to);
    });
    
    function formatDate(date) {
        var year = date.getFullYear();
        var month = String(date.getMonth() + 1).padStart(2, '0');
        var day = String(date.getDate()).padStart(2, '0');
        return year + '-' + month + '-' + day;
    }
    
    // Reset Filters
    $('#resetFilters').click(function() {
        $('#date_from').val('');
        $('#date_to').val('');
        $('#quickDate').val('');
        $('#container_status').val('all');
        $('#customer_id').val('all');
        $('#payment_method').val('all');
        $('#reportFilters').submit();
    });
});
</script>
<?= $this->endSection() ?>