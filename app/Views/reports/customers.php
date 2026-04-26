<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Customer Outstanding Report<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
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
        color: #dc3545;
    }
    .table-container {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e9ecef;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-people"></i> Customer Outstanding Report</h2>
        <p class="text-muted mb-0">Customers with outstanding balances</p>
    </div>
    <div>
        <a href="<?= base_url('reports/export/customers') ?>" class="btn btn-success">
            <i class="bi bi-file-excel"></i> Export to Excel
        </a>
        <a href="<?= base_url('reports') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value"><?= count($customers) ?></div>
            <div class="stat-label">Customers with Balance</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value">$<?= number_format($totalOutstanding, 2) ?></div>
            <div class="stat-label">Total Outstanding</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value">$<?= number_format($totalOutstanding / (count($customers) ?: 1), 2) ?></div>
            <div class="stat-label">Average per Customer</div>
        </div>
    </div>
</div>

<!-- Customers Table -->
<div class="table-container">
    <div class="table-responsive">
        <table class="table data-table" id="customersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Outstanding Balance</th>
                    <th>Registered Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($customers as $customer): ?>
                <tr>
                    <td><?= $customer['id'] ?></a>
                    <td><strong><?= $customer['customer_name'] ?></strong></a>
                    <td><?= $customer['phone'] ?? '-' ?></a>
                    <td><?= $customer['email'] ?? '-' ?></a>
                    <td><strong class="text-danger">$<?= number_format($customer['total_outstanding'], 2) ?></strong></a>
                    <td><?= date('d M Y', strtotime($customer['created_at'])) ?></a>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($customers)): ?>
                <tr><td colspan="6" class="text-center">No customers with outstanding balance</a></tr>
                <?php endif; ?>
            </tbody>
            <tfoot class="table-primary">
                <tr>
                    <th colspan="4" class="text-end">Total:</th>
                    <th>$<?= number_format($totalOutstanding, 2) ?></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#customersTable').DataTable({
        order: [[4, 'desc']],
        pageLength: 10,
        responsive: true
    });
});
</script>
<?= $this->endSection() ?>