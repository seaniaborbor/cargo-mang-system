<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Container Report<?= $this->endSection() ?>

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
    .status-LOADING { color: #ff9800; }
    .status-INTRANSIT { color: #2196f3; }
    .status-ARRIVED { color: #4caf50; }
    .status-DELIVERED { color: #009688; }
    .status-DEPARTED { color: #9c27b0; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-box"></i> Container Report</h2>
        <p class="text-muted mb-0">All containers with status summary</p>
    </div>
    <div>
        <a href="<?= base_url('reports/export/containers') ?>" class="btn btn-success">
            <i class="bi bi-file-excel"></i> Export to Excel
        </a>
        <a href="<?= base_url('reports') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <div class="filter-title">
        <i class="bi bi-funnel"></i> Filter Containers
    </div>
    <form method="get" action="<?= base_url('reports/containers') ?>" class="row g-3">
        <div class="col-md-4">
            <label class="form-label small">Container Status</label>
            <select name="status" class="form-select">
                <option value="all" <?= ($selectedStatus ?? '') == 'all' ? 'selected' : '' ?>>All Status</option>
                <option value="LOADING" <?= ($selectedStatus ?? '') == 'LOADING' ? 'selected' : '' ?>>Loading</option>
                <option value="IN TRANSIT" <?= ($selectedStatus ?? '') == 'IN TRANSIT' ? 'selected' : '' ?>>In Transit</option>
                <option value="ARRIVED" <?= ($selectedStatus ?? '') == 'ARRIVED' ? 'selected' : '' ?>>Arrived</option>
                <option value="DELIVERED" <?= ($selectedStatus ?? '') == 'DELIVERED' ? 'selected' : '' ?>>Delivered</option>
                <option value="DEPARTED" <?= ($selectedStatus ?? '') == 'DEPARTED' ? 'selected' : '' ?>>Departed</option>
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-search"></i> Apply Filter
            </button>
        </div>
        <div class="col-md-4 d-flex align-items-end justify-content-end">
            <a href="<?= base_url('reports/containers') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-repeat"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Status Summary Cards -->
<div class="row mb-4">
    <?php foreach($statusCounts as $status => $count): ?>
    <div class="col-md-2 col-4 mb-2">
        <div class="stat-card">
            <div class="stat-value status-<?= str_replace(' ', '', $status) ?>"><?= $count ?></div>
            <div class="stat-label"><?= $status ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Containers Table -->
<div class="table-container">
    <div class="table-responsive">
        <table class="table data-table" id="containersTable">
            <thead>
                <tr>
                    <th>Container No</th>
                    <th>Seal No</th>
                    <th>Consignee</th>
                    <th>Loading Date</th>
                    <th>ETA</th>
                    <th>Total CBM</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($containers as $container): ?>
                <tr>
                    <td><strong><?= $container['container_no'] ?></strong></td>
                    <td><?= $container['seal_no'] ?? '-' ?></td>
                    <td><?= $container['consignee_name'] ?></td>
                    <td><?= date('d M Y', strtotime($container['loading_date'])) ?></td>
                    <td><?= date('d M Y', strtotime($container['eta'])) ?></td>
                    <td><?= number_format($container['total_cbm'], 3) ?> m³</a>
                    <td><strong>$<?= number_format($container['total_amount'], 2) ?></strong></a>
                    <td>
                        <?php
                            $statusClass = '';
                            if ($container['status'] == 'LOADING') $statusClass = 'warning';
                            elseif ($container['status'] == 'IN TRANSIT') $statusClass = 'info';
                            elseif ($container['status'] == 'ARRIVED') $statusClass = 'success';
                            elseif ($container['status'] == 'DELIVERED') $statusClass = 'secondary';
                            elseif ($container['status'] == 'DEPARTED') $statusClass = 'primary';
                        ?>
                        <span class="badge bg-<?= $statusClass ?>">
                            <?= $container['status'] ?>
                        </span>
                    </a>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($containers)): ?>
                <tr>
                    <td colspan="8" class="text-center">No containers found</a>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#containersTable').DataTable({
        order: [[3, 'desc']],
        pageLength: 10,
        responsive: true,
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ containers"
        }
    });
});
</script>
<?= $this->endSection() ?>