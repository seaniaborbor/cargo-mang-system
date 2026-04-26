<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Payment Collection Report<?= $this->endSection() ?>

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
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        border: 1px solid #e9ecef;
    }
    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #28a745;
    }
    .stat-label {
        font-size: 12px;
        color: #6c757d;
        text-transform: uppercase;
    }
    .table-container {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e9ecef;
    }
    .data-table thead th {
        background: #f8f9fa;
        font-weight: 600;
        padding: 14px 12px;
    }
    .btn-outline-clean {
        background: transparent;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 6px 12px;
        transition: all 0.2s;
    }
    .btn-outline-clean:hover {
        background: #f8f9fa;
        border-color: #667eea;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-receipt"></i> Payment Collection Report</h2>
        <p class="text-muted mb-0">Track all payments by date range</p>
    </div>
    <div>
        <a href="<?= base_url('reports') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <div class="filter-title">
        <i class="bi bi-funnel"></i> Filter Payments
    </div>
    <form method="get" action="<?= base_url('reports/payments') ?>" class="row g-3">
        <div class="col-md-3">
            <label class="form-label small">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="<?= $startDate ?? date('Y-m-01') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small">End Date</label>
            <input type="date" name="end_date" class="form-control" value="<?= $endDate ?? date('Y-m-t') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Customer</label>
            <select name="customer_id" class="form-select">
                <option value="all">All Customers</option>
                <?php foreach($customers as $cust): ?>
                <option value="<?= $cust['id'] ?>" <?= ($selectedCustomerId ?? '') == $cust['id'] ? 'selected' : '' ?>><?= $cust['customer_name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Payment Method</label>
            <select name="payment_method" class="form-select">
                <option value="all">All Methods</option>
                <option value="CASH" <?= ($selectedPaymentMethod ?? '') == 'CASH' ? 'selected' : '' ?>>Cash</option>
                <option value="BANK TRANSFER" <?= ($selectedPaymentMethod ?? '') == 'BANK TRANSFER' ? 'selected' : '' ?>>Bank Transfer</option>
                <option value="CHECK" <?= ($selectedPaymentMethod ?? '') == 'CHECK' ? 'selected' : '' ?>>Check</option>
                <option value="MOBILE MONEY" <?= ($selectedPaymentMethod ?? '') == 'MOBILE MONEY' ? 'selected' : '' ?>>Mobile Money</option>
            </select>
        </div>
        <div class="col-md-12 text-end">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-search"></i> Apply Filters
            </button>
            <a href="<?= base_url('reports/payments') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-repeat"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value"><?= count($payments) ?></div>
            <div class="stat-label">Total Transactions</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value">$<?= number_format($totalPayments, 2) ?></div>
            <div class="stat-label">Total Collected</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value">$<?= number_format($totalPayments / (count($payments) ?: 1), 2) ?></div>
            <div class="stat-label">Average Payment</div>
        </div>
    </div>
</div>

<!-- Payments Table -->
<div class="table-container">
    <div class="table-responsive">
        <table class="table data-table" id="paymentsTable">
            <thead>
                <tr>
                    <th>Receipt No</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Cargo No</th>
                    <th>Container</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Reference</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($payments as $payment): ?>
                <tr>
                    <td><strong>#<?= $payment['id'] ?></strong></td>
                    <td><?= date('d M Y', strtotime($payment['payment_date'])) ?></td>
                    <td><strong><?= $payment['customer_name'] ?></strong></td>
                    <td><?= $payment['cargo_no'] ?? '-' ?></td>
                    <td><?= $payment['container_no'] ?? '-' ?></td>
                    <td><strong class="text-success">$<?= number_format($payment['amount_paid'], 2) ?></strong></td>
                    <td><?= $payment['payment_method'] ?></td>
                    <td><?= $payment['reference_no'] ?? '-' ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($payments)): ?>
                <tr><td colspan="8" class="text-center">No payments found for selected period</a></tr>
                <?php endif; ?>
            </tbody>
            <tfoot class="table-primary">
                <tr>
                    <th colspan="5" class="text-end">Total:</th>
                    <th>$<?= number_format($totalPayments, 2) ?></th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#paymentsTable').DataTable({
        order: [[1, 'desc']],
        pageLength: 10,
        responsive: true,
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries"
        }
    });
});
</script>
<?= $this->endSection() ?>