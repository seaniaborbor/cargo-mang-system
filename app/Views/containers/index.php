<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Containers<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .filter-section {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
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

    .stat-carousel-item {
        padding: 5px;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        font-size: 32px;
        margin-bottom: 10px;
        display: inline-block;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 12px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .container-table-container {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }

    .container-table {
        margin-bottom: 0;
    }

    .container-table thead th {
        background: #f8f9fa;
        color: #2c3e50;
        font-weight: 600;
        font-size: 13px;
        padding: 14px 12px;
        border-bottom: 2px solid #dee2e6;
    }

    .container-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
    }

    .container-table tbody tr:hover {
        background: #f8f9fa;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-LOADING {
        background: #fff3e0;
        color: #ff9800;
    }

    .status-INTRANSIT {
        background: #e3f2fd;
        color: #2196f3;
    }

    .status-ARRIVED {
        background: #e8f5e9;
        color: #4caf50;
    }

    .status-DELIVERED {
        background: #e0f2f1;
        color: #009688;
    }

    .status-DEPARTED {
        background: #f3e5f5;
        color: #9c27b0;
    }

    .eta-badge {
        font-size: 10px;
        padding: 2px 8px;
        border-radius: 20px;
        margin-left: 6px;
    }

    .eta-soon {
        background: #fff3e0;
        color: #ff9800;
    }

    .eta-overdue {
        background: #fee2e2;
        color: #dc3545;
    }

    .action-buttons {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .clear-filter {
        cursor: pointer;
        font-size: 12px;
    }

    .clear-filter:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .container-table thead {
            display: none;
        }

        .container-table tbody td {
            display: block;
            padding: 10px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-1"><i class="bi bi-box"></i> Container Management</h2>
        <p class="text-muted mb-0">Manage all shipping containers and track their status</p>
    </div>
    <div>
        <a href="<?= base_url('containers/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Container
        </a>
    </div>
</div>

<!-- Statistics Carousel -->
<div class="mb-4">
    <div class="owl-carousel owl-theme stats-carousel">
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-primary"><i class="bi bi-box"></i></div>
                <div class="stat-value"><?= count($containers) ?></div>
                <div class="stat-label">Total Containers</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-success"><i class="bi bi-truck"></i></div>
                <div class="stat-value">
                    <?= count(array_filter($containers, function ($c) {
                        return $c['status'] == 'IN TRANSIT' || $c['status'] == 'LOADING';
                    })) ?>
                </div>
                <div class="stat-label">Active</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-info"><i class="bi bi-calendar-check"></i></div>
                <div class="stat-value">
                    <?= count(array_filter($containers, function ($c) {
                        return $c['status'] == 'ARRIVED';
                    })) ?>
                </div>
                <div class="stat-label">Arrived</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-warning"><i class="bi bi-clock"></i></div>
                <div class="stat-value">
                    <?= count(array_filter($containers, function ($c) {
                        return strtotime($c['eta']) < strtotime('+7 days') && strtotime($c['eta']) > time() && $c['status'] != 'ARRIVED' && $c['status'] != 'DELIVERED';
                    })) ?>
                </div>
                <div class="stat-label">Arriving Soon</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-danger"><i class="bi bi-exclamation-triangle"></i></div>
                <div class="stat-value">
                    <?= count(array_filter($containers, function ($c) {
                        return strtotime($c['eta']) < time() && $c['status'] != 'ARRIVED' && $c['status'] != 'DELIVERED';
                    })) ?>
                </div>
                <div class="stat-label">Overdue</div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <div class="filter-title">
        <i class="bi bi-funnel"></i> Filter Containers
    </div>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label small">Status</label>
            <select id="filterStatus" class="form-select form-select-sm">
                <option value="all">All Status</option>
                <option value="LOADING">Loading</option>
                <option value="IN TRANSIT">In Transit</option>
                <option value="ARRIVED">Arrived</option>
                <option value="DELIVERED">Delivered</option>
                <option value="DEPARTED">Departed</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">ETA Status</label>
            <select id="filterEta" class="form-select form-select-sm">
                <option value="all">All</option>
                <option value="soon">Arriving Soon (7 days)</option>
                <option value="overdue">Overdue</option>
                <option value="upcoming">Upcoming (>7 days)</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Date Range</label>
            <select id="filterDate" class="form-select form-select-sm">
                <option value="all">All Time</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
                <option value="year">This Year</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Search</label>
            <input type="text" id="filterSearch" class="form-control form-control-sm"
                placeholder="Container No, Consignee...">
        </div>
    </div>
    <div class="mt-3 text-end">
        <button id="clearFilters" class="btn btn-sm btn-outline-secondary clear-filter">
            <i class="bi bi-x-circle"></i> Clear All Filters
        </button>
    </div>
</div>

<!-- Container Table -->
<div class="container-table-container">
    <div class="table-responsive">
        <table class="table container-table" id="containersTable">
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
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($containers as $container): ?>
                    <tr data-status="<?= $container['status'] ?>" data-eta="<?= $container['eta'] ?>"
                        data-created="<?= $container['created_at'] ?>">
                        <td><strong><?= $container['container_no'] ?></strong></td>
                        <td><?= $container['seal_no'] ?? '-' ?></td>
                        <td><?= substr($container['consignee_name'], 0, 35) ?><?= strlen($container['consignee_name']) > 35 ? '...' : '' ?>
                        </td>
                        <td><?= date('d M Y', strtotime($container['loading_date'])) ?></td>
                        <td>
                            <?= date('d M Y', strtotime($container['eta'])) ?>
                            <?php if (strtotime($container['eta']) < strtotime('+7 days') && strtotime($container['eta']) > time() && $container['status'] != 'ARRIVED' && $container['status'] != 'DELIVERED'): ?>
                                <span class="eta-badge eta-soon">Soon</span>
                            <?php endif; ?>
                            <?php if (strtotime($container['eta']) < time() && $container['status'] != 'ARRIVED' && $container['status'] != 'DELIVERED'): ?>
                                <span class="eta-badge eta-overdue">Overdue</span>
                            <?php endif; ?>
                        </td>
                        <td><?= number_format($container['total_cbm'], 3) ?> m³</td>
                        <td><strong>$<?= number_format($container['total_amount'], 2) ?></strong></td>
                        <td>
                            <!-- Status select - using class instead of ID -->
                            <select class="form-select form-select-sm container-status-select" data-id="<?= $container['id'] ?>" data-current-status="<?= $container['status'] ?>" style="min-width: 130px;">
                                <option value="<?= $container['status'] ?>" selected>🔒 <?= $container['status'] ?></option>
                                <option disabled>──────────</option>
                                <?php
                                if (isset($containerModel)) {
                                    $allowedNext = $containerModel->getAllowedNextStatuses($container['status']);
                                    foreach ($allowedNext as $next):
                                        $icon = match($next) {
                                            'LOADING' => '🚚',
                                            'IN TRANSIT' => '✈️',
                                            'ARRIVED' => '✅',
                                            'DELIVERED' => '📦',
                                            'DEPARTED' => '🛫',
                                            default => '➡️'
                                        };
                                ?>
                                    <option value="<?= $next ?>"><?= $icon ?> <?= $next ?></option>
                                <?php 
                                    endforeach;
                                }
                                ?>
                            </select>
                         </a>
                        <td>
                            <div class="action-buttons">
                                <a href="<?= base_url('containers/view/' . $container['id']) ?>"
                                    class="btn btn-sm btn-outline-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= base_url('containers/edit/' . $container['id']) ?>"
                                    class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if (session()->get('role') == 'admin'): ?>
                                    <button
                                        onclick="confirmDelete('<?= base_url('containers/delete/' . $container['id']) ?>', '<?= $container['container_no'] ?>')"
                                        class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                         </a>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function () {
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
                1000: { items: 5 }
            }
        });

        // Initialize DataTable
        var table = $('#containersTable').DataTable({
            order: [[4, 'asc']],
            pageLength: 10,
            responsive: true,
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ containers",
                emptyTable: "No containers found"
            }
        });

        // Custom filtering function
        function applyFilters() {
            var statusFilter = $('#filterStatus').val();
            var etaFilter = $('#filterEta').val();
            var dateFilter = $('#filterDate').val();
            var searchTerm = $('#filterSearch').val().toLowerCase();

            $.fn.dataTable.ext.search = [];

            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                var row = table.row(dataIndex).node();
                var rowStatus = $(row).data('status');
                var rowEta = $(row).data('eta');
                var rowCreated = $(row).data('created');
                var rowText = $(row).text().toLowerCase();
                var today = new Date();
                today.setHours(0, 0, 0, 0);

                // Status filter
                if (statusFilter !== 'all' && rowStatus !== statusFilter) {
                    return false;
                }

                // ETA filter
                var etaDate = new Date(rowEta);
                var daysUntilEta = Math.ceil((etaDate - today) / (1000 * 60 * 60 * 24));

                if (etaFilter === 'soon' && (daysUntilEta > 7 || daysUntilEta < 0 || rowStatus === 'ARRIVED' || rowStatus === 'DELIVERED')) {
                    return false;
                }
                if (etaFilter === 'overdue' && (daysUntilEta >= 0 || rowStatus === 'ARRIVED' || rowStatus === 'DELIVERED')) {
                    return false;
                }
                if (etaFilter === 'upcoming' && (daysUntilEta <= 7 || daysUntilEta < 0)) {
                    return false;
                }

                // Date filter (by created date)
                var createdDate = new Date(rowCreated);
                if (dateFilter === 'week') {
                    var weekAgo = new Date(today);
                    weekAgo.setDate(today.getDate() - 7);
                    if (createdDate < weekAgo) return false;
                } else if (dateFilter === 'month') {
                    if (createdDate.getMonth() !== today.getMonth() || createdDate.getFullYear() !== today.getFullYear()) return false;
                } else if (dateFilter === 'year') {
                    if (createdDate.getFullYear() !== today.getFullYear()) return false;
                }

                // Search filter
                if (searchTerm !== '' && !rowText.includes(searchTerm)) {
                    return false;
                }

                return true;
            });

            table.draw();
        }

        // Bind filter events
        $('#filterStatus, #filterEta, #filterDate, #filterSearch').on('change keyup', function () {
            applyFilters();
        });

        // Clear all filters
        $('#clearFilters').click(function () {
            $('#filterStatus').val('all');
            $('#filterEta').val('all');
            $('#filterDate').val('all');
            $('#filterSearch').val('');
            applyFilters();
        });

        // Status change handler - using class instead of ID
        $(document).on('change', '.container-status-select', function () {
            var select = $(this);
            var containerId = select.data('id');
            var newStatus = select.val();
            var currentStatus = select.data('current-status');

            // Don't allow selecting the same status
            if (newStatus === currentStatus) {
                Swal.fire('Info', 'No change in status', 'info');
                select.val(currentStatus);
                return;
            }

            // Get status icon/message
            var statusMessages = {
                'IN TRANSIT': 'Container will be marked as IN TRANSIT',
                'ARRIVED': 'Container has arrived! All cargo items will be updated to ARRIVED.',
                'DELIVERED': 'Container is delivered! All cargo items will be updated to DELIVERED.',
                'DEPARTED': 'Container has departed.'
            };

            var message = statusMessages[newStatus] || `Update container status to ${newStatus}?`;

            Swal.fire({
                title: 'Change Status?',
                html: `${message}<br><small class="text-muted">This action cannot be undone.</small>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Yes, update it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url("containers/updateStatus") ?>/' + containerId,
                        type: 'POST',
                        data: {
                            status: newStatus,
                            <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.success) {
                                Swal.fire('Updated!', response.message, 'success');
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                Swal.fire('Error', response.message, 'error');
                                // Revert select value
                                select.val(currentStatus);
                            }
                        },
                        error: function () {
                            Swal.fire('Error', 'Failed to update status', 'error');
                            select.val(currentStatus);
                        }
                    });
                } else {
                    select.val(currentStatus);
                }
            });
        });
    });

    function confirmDelete(url, containerNo) {
        Swal.fire({
            title: 'Delete Container?',
            text: `Delete container ${containerNo}? This action cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#667eea',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
</script>
<?= $this->endSection() ?>