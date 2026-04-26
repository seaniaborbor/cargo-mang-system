<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Activity Log<?= $this->endSection() ?>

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
    .action-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .action-LOGIN { background: #e3f2fd; color: #2196f3; }
    .action-LOGOUT { background: #e0f2f1; color: #009688; }
    .action-CREATE { background: #e8f5e9; color: #4caf50; }
    .action-UPDATE { background: #fff3e0; color: #ff9800; }
    .action-DELETE { background: #fee2e2; color: #dc3545; }
    .action-default { background: #f0f0f0; color: #666; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-clock-history"></i> Activity Log</h2>
        <p class="text-muted mb-0">Track all user activities and system events</p>
    </div>
    <div>
        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#clearModal">
            <i class="bi bi-trash"></i> Clear Old Logs
        </button>
    </div>
</div>

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value text-primary"><?= $totalActivities ?></div>
            <div class="stat-label">Total Activities</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value text-success"><?= $todayActivities ?></div>
            <div class="stat-label">Today</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value text-info"><?= $uniqueUsers ?></div>
            <div class="stat-label">Active Users</div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <div class="filter-title">
        <i class="bi bi-funnel"></i> Filter Activities
    </div>
    <form method="get" action="<?= base_url('activity') ?>" class="row g-3">
        <div class="col-md-3">
            <label class="form-label small">Action Type</label>
            <select name="action" class="form-select">
                <option value="all" <?= ($selectedAction ?? '') == 'all' ? 'selected' : '' ?>>All Actions</option>
                <?php foreach($actions as $act): ?>
                <option value="<?= $act['action'] ?>" <?= ($selectedAction ?? '') == $act['action'] ? 'selected' : '' ?>><?= $act['action'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">User</label>
            <select name="user_id" class="form-select">
                <option value="all" <?= ($selectedUserId ?? '') == 'all' ? 'selected' : '' ?>>All Users</option>
                <?php foreach($users as $user): ?>
                <option value="<?= $user['id'] ?>" <?= ($selectedUserId ?? '') == $user['id'] ? 'selected' : '' ?>><?= $user['username'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Date From</label>
            <input type="date" name="date_from" class="form-control" value="<?= $dateFrom ?? '' ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Date To</label>
            <input type="date" name="date_to" class="form-control" value="<?= $dateTo ?? '' ?>">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search"></i> Filter
            </button>
        </div>
    </form>
</div>

<!-- Activities Table -->
<div class="table-container">
    <div class="table-responsive">
        <table class="table data-table" id="activitiesTable">
            <thead>
                <tr>
                    <th>Time</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Details</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($activities as $activity): ?>
                <tr>
                    <td><?= date('d M Y H:i:s', strtotime($activity['created_at'])) ?></a>
                    <td>
                        <strong><?= $activity['username'] ?? 'System' ?></strong>
                        <?php if($activity['email']): ?>
                        <br><small class="text-muted"><?= $activity['email'] ?></small>
                        <?php endif; ?>
                    </a>
                    <td>
                        <span class="action-badge action-<?= explode('_', $activity['action'])[0] ?>">
                            <?= $activity['action'] ?>
                        </span>
                    </a>
                    <td><?= $activity['details'] ?? '-' ?></a>
                    <td><code><?= $activity['ip_address'] ?? '-' ?></code></a>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($activities)): ?>
                <tr><td colspan="5" class="text-center">No activities found</a></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Clear Logs Modal -->
<div class="modal fade" id="clearModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-trash"></i> Clear Old Activity Logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('activity/clear') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Delete logs older than (days)</label>
                        <select name="days" class="form-select">
                            <option value="7">7 days</option>
                            <option value="14">14 days</option>
                            <option value="30" selected>30 days</option>
                            <option value="60">60 days</option>
                            <option value="90">90 days</option>
                        </select>
                        <div class="help-text mt-2 text-muted">
                            <i class="bi bi-info-circle"></i> This action cannot be undone.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Clear Logs</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#activitiesTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 25,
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