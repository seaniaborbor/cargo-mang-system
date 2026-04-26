<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>User Management<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .page-header {
        margin-bottom: 24px;
    }
    .page-header h2 {
        font-size: 24px;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 4px;
    }
    .page-header p {
        color: #6c757d;
        font-size: 14px;
    }
    
    /* Carousel Stats */
    .stat-carousel-item {
        padding: 5px;
    }
    .stat-card {
        background: white;
        border-radius: 14px;
        padding: 18px;
        text-align: center;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        transition: all 0.2s;
        border: 1px solid #eef2f6;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border-color: #667eea;
    }
    .stat-icon {
        font-size: 28px;
        margin-bottom: 8px;
        display: inline-block;
    }
    .stat-value {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 4px;
        color: #1e293b;
    }
    .stat-label {
        font-size: 11px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    
    /* Filter Section */
    .filter-section {
        background: white;
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 24px;
        border: 1px solid #eef2f6;
    }
    .filter-title {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 14px;
        color: #1e293b;
    }
    .filter-title i {
        margin-right: 6px;
        color: #667eea;
    }
    
    /* Table */
    .users-table-container {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #eef2f6;
    }
    .users-table {
        width: 100%;
        border-collapse: collapse;
    }
    .users-table thead th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
    }
    .users-table tbody td {
        padding: 14px 16px;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        vertical-align: middle;
    }
    .users-table tbody tr:hover {
        background: #fafbff;
    }
    
    .username-cell {
        font-weight: 600;
        color: #1e293b;
    }
    .badge-you {
        background: #e0e7ff;
        color: #4f46e5;
        font-size: 9px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 20px;
        margin-left: 8px;
    }
    
    .role-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .role-admin {
        background: #fee2e2;
        color: #dc2626;
    }
    .role-staff {
        background: #fef3c7;
        color: #d97706;
    }
    .role-viewer {
        background: #e0e7ff;
        color: #4f46e5;
    }
    
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-active {
        background: #dcfce7;
        color: #16a34a;
    }
    .status-inactive {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .action-btn {
        background: transparent;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 5px 9px;
        margin: 0 2px;
        transition: all 0.2s;
        color: #64748b;
        display: inline-block;
    }
    .action-btn:hover {
        border-color: #667eea;
        color: #667eea;
    }
    .action-btn-danger:hover {
        border-color: #dc2626;
        color: #dc2626;
    }
    
    .btn-primary-clean {
        background: #667eea;
        border: none;
        border-radius: 8px;
        padding: 8px 20px;
        font-weight: 500;
        transition: all 0.2s;
        color: white;
        text-decoration: none;
    }
    .btn-primary-clean:hover {
        background: #5a67d8;
        transform: translateY(-1px);
        color: white;
    }
    
    .clear-filter {
        cursor: pointer;
        font-size: 12px;
    }
    .clear-filter:hover {
        text-decoration: underline;
    }
    
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 12px;
        margin-left: 8px;
    }
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 4px 8px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2>User Management</h2>
        <p>Manage system users and their access roles</p>
    </div>
    <a href="<?= base_url('users/create') ?>" class="btn-primary-clean">
        <i class="bi bi-plus-circle"></i> Add User
    </a>
</div>

<!-- Statistics Carousel -->
<div class="mb-4">
    <div class="owl-carousel owl-theme stats-carousel">
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-primary"><i class="bi bi-people"></i></div>
                <div class="stat-value"><?= count($users) ?></div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-success"><i class="bi bi-check-circle"></i></div>
                <div class="stat-value">
                    <?php 
                        $activeUsers = array_filter($users, function($u) { 
                            return $u['status'] == 'active'; 
                        });
                        echo count($activeUsers);
                    ?>
                </div>
                <div class="stat-label">Active Users</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-danger"><i class="bi bi-shield-lock"></i></div>
                <div class="stat-value">
                    <?php 
                        $adminUsers = array_filter($users, function($u) { 
                            return $u['role'] == 'admin'; 
                        });
                        echo count($adminUsers);
                    ?>
                </div>
                <div class="stat-label">Administrators</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-warning"><i class="bi bi-person-badge"></i></div>
                <div class="stat-value">
                    <?php 
                        $staffUsers = array_filter($users, function($u) { 
                            return $u['role'] == 'staff'; 
                        });
                        echo count($staffUsers);
                    ?>
                </div>
                <div class="stat-label">Staff Members</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-info"><i class="bi bi-eye"></i></div>
                <div class="stat-value">
                    <?php 
                        $viewerUsers = array_filter($users, function($u) { 
                            return $u['role'] == 'viewer'; 
                        });
                        echo count($viewerUsers);
                    ?>
                </div>
                <div class="stat-label">Viewers</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-secondary"><i class="bi bi-calendar-week"></i></div>
                <div class="stat-value">
                    <?php 
                        $recentUsers = array_filter($users, function($u) { 
                            return strtotime($u['created_at']) > strtotime('-30 days'); 
                        });
                        echo count($recentUsers);
                    ?>
                </div>
                <div class="stat-label">New (30 days)</div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <div class="filter-title">
        <i class="bi bi-funnel"></i> Filter Users
    </div>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label small">Role</label>
            <select id="filterRole" class="form-select form-select-sm">
                <option value="all">All Roles</option>
                <option value="admin">Admin</option>
                <option value="staff">Staff</option>
                <option value="viewer">Viewer</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Status</label>
            <select id="filterStatus" class="form-select form-select-sm">
                <option value="all">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Date Registered</label>
            <select id="filterDate" class="form-select form-select-sm">
                <option value="all">All Time</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
                <option value="year">This Year</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Search</label>
            <input type="text" id="filterSearch" class="form-control form-control-sm" placeholder="Username, Email...">
        </div>
    </div>
    <div class="mt-3 text-end">
        <button id="clearFilters" class="btn btn-sm btn-outline-secondary clear-filter">
            <i class="bi bi-x-circle"></i> Clear All Filters
        </button>
    </div>
</div>

<!-- Users Table -->
<div class="users-table-container">
    <div class="table-responsive">
        <table class="users-table" id="usersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Last Login</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr data-role="<?= $user['role'] ?>" data-status="<?= $user['status'] ?>" data-created="<?= $user['created_at'] ?>">
                    <td><?= $user['id'] ?></td>
                    <td>
                        <span class="username-cell"><?= $user['username'] ?></span>
                        <?php if($user['id'] == session()->get('user_id')): ?>
                            <span class="badge-you">You</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $user['email'] ?></td>
                    <td>
                        <span class="role-badge role-<?= $user['role'] ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="status-badge status-<?= $user['status'] ?>">
                            <?= ucfirst($user['status']) ?>
                        </span>
                    </td>
                    <td><?= $user['last_login'] ? date('M d, Y H:i', strtotime($user['last_login'])) : 'Never' ?></td>
                    <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                    <td>
                        <a href="<?= base_url('users/edit/' . $user['id']) ?>" class="action-btn" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <?php if($user['id'] != session()->get('user_id')): ?>
                        <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('users/delete/' . $user['id']) ?>', '<?= $user['username'] ?>')" class="action-btn action-btn-danger" title="Delete">
                            <i class="bi bi-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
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
    // Initialize Owl Carousel for stats
    $('.stats-carousel').owlCarousel({
        loop: true,
        margin: 15,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 4000,
        autoplayHoverPause: true,
        responsive: {
            0: { items: 2 },
            576: { items: 3 },
            768: { items: 4 },
            1000: { items: 6 }
        }
    });

    // Initialize DataTable
    var table = $('#usersTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ users",
            emptyTable: "No users found"
        }
    });

    // Custom filtering function
    function applyFilters() {
        var role = $('#filterRole').val();
        var status = $('#filterStatus').val();
        var dateRange = $('#filterDate').val();
        var searchTerm = $('#filterSearch').val().toLowerCase();

        $.fn.dataTable.ext.search = [];

        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            var row = table.row(dataIndex).node();
            var rowRole = $(row).data('role');
            var rowStatus = $(row).data('status');
            var rowCreated = $(row).data('created');
            var rowText = $(row).text().toLowerCase();

            if (role !== 'all' && rowRole !== role) return false;
            if (status !== 'all' && rowStatus !== status) return false;

            if (dateRange !== 'all') {
                var createdDate = new Date(rowCreated);
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if (dateRange === 'week') {
                    var weekAgo = new Date(today);
                    weekAgo.setDate(today.getDate() - 7);
                    if (createdDate < weekAgo) return false;
                } else if (dateRange === 'month') {
                    if (createdDate.getMonth() !== today.getMonth() || createdDate.getFullYear() !== today.getFullYear()) return false;
                } else if (dateRange === 'year') {
                    if (createdDate.getFullYear() !== today.getFullYear()) return false;
                }
            }
            
            if (searchTerm !== '' && !rowText.includes(searchTerm)) return false;
            return true;
        });

        table.draw();
    }

    // Bind filter events
    $('#filterRole, #filterStatus, #filterDate, #filterSearch').on('change keyup', function() {
        applyFilters();
    });
    
    // Clear all filters
    $('#clearFilters').click(function() {
        $('#filterRole').val('all');
        $('#filterStatus').val('all');
        $('#filterDate').val('all');
        $('#filterSearch').val('');
        applyFilters();
    });
    
    // Initial filter apply
    applyFilters();
});

function confirmDelete(url, username) {
    Swal.fire({
        title: 'Delete User?',
        text: `Are you sure you want to delete "${username}"? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>
<?= $this->endSection() ?>