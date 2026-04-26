<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Revenue Report<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .filter-section {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        border: 1px solid #e9ecef;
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
        <h2 class="mb-1"><i class="bi bi-currency-dollar"></i> Revenue Report</h2>
        <p class="text-muted mb-0">Track revenue by period</p>
    </div>
    <div>
        <a href="<?= base_url('reports') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="get" action="<?= base_url('reports/revenue') ?>" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Period</label>
            <select name="period" class="form-select">
                <option value="monthly" <?= ($period ?? 'monthly') == 'monthly' ? 'selected' : '' ?>>Monthly</option>
                <option value="daily" <?= ($period ?? '') == 'daily' ? 'selected' : '' ?>>Daily</option>
                <option value="yearly" <?= ($period ?? '') == 'yearly' ? 'selected' : '' ?>>Yearly</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Year</label>
            <select name="year" class="form-select">
                <?php foreach($years as $y): ?>
                <option value="<?= $y ?>" <?= ($year ?? '') == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search"></i> Apply
            </button>
        </div>
    </form>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value">$<?= number_format(array_sum(array_column($revenue, 'total')), 2) ?></div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value"><?= array_sum(array_column($revenue, 'count')) ?></div>
            <div class="stat-label">Transactions</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value">$<?= number_format(array_sum(array_column($revenue, 'total')) / (count($revenue) ?: 1), 2) ?></div>
            <div class="stat-label">Average per Period</div>
        </div>
    </div>
</div>

<!-- Revenue Table -->
<div class="table-container">
    <div class="table-responsive">
        <table class="table data-table" id="revenueTable">
            <thead>
                <tr>
                    <th><?= ($period ?? 'monthly') == 'daily' ? 'Date' : (($period ?? 'monthly') == 'monthly' ? 'Month' : 'Year') ?></th>
                    <th>Transactions</th>
                    <th>Total Revenue</th>
                    <th>Average</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($revenue as $row): ?>
                <tr>
                    <td><strong><?= ($period ?? 'monthly') == 'daily' ? date('d M Y', strtotime($row['date'])) : (($period ?? 'monthly') == 'monthly' ? $row['month'] : $row['year']) ?></strong></td>
                    <td><?= number_format($row['count']) ?></a>
                    <td><strong class="text-success">$<?= number_format($row['total'], 2) ?></strong></a>
                    <td>$<?= number_format($row['total'] / ($row['count'] ?: 1), 2) ?></a>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#revenueTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 10,
        responsive: true
    });
});
</script>
<?= $this->endSection() ?>