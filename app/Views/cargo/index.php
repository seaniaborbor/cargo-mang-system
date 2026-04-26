<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Cargo Log<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .filter-section {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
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
        border: 1px solid #e9ecef;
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
        color: #2c3e50;
    }

    .stat-label {
        font-size: 12px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table-container {
        background: white;
        border-radius: 12px;
        padding: 0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }

    .data-table thead th {
        background: #f8f9fa;
        color: #2c3e50;
        font-weight: 600;
        font-size: 12px;
        padding: 14px 12px;
        border-bottom: 2px solid #dee2e6;
        text-align: left;
    }

    .data-table tbody td {
        padding: 12px 12px;
        font-size: 13px;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }

    .data-table tbody tr:hover {
        background: #f8f9fa;
    }

    .cargo-number {
        font-family: 'Courier New', monospace;
        font-weight: 700;
        background: #f0f3ff;
        padding: 4px 8px;
        border-radius: 6px;
        display: inline-block;
        font-size: 12px;
        color: #667eea;
    }

    .btn-outline-clean {
        background: transparent;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 12px;
        transition: all 0.2s;
    }

    .btn-outline-clean:hover {
        background: #f8f9fa;
        border-color: #667eea;
    }

    .clear-filter {
        cursor: pointer;
        font-size: 12px;
    }

    .clear-filter:hover {
        text-decoration: underline;
    }

    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length {
        padding: 15px;
    }

    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 5px 10px;
        margin: 0 5px;
    }

    .action-buttons {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    @media (max-width: 768px) {
        .data-table thead {
            display: none;
        }

        .data-table tbody td {
            display: block;
            padding: 10px;
        }

        .action-buttons {
            justify-content: center;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-1"><i class="bi bi-truck"></i> Cargo Log</h2>
        <p class="text-muted mb-0">Track and manage all cargo shipments across containers</p>
    </div>
    <div>
        <a href="<?= base_url('containers') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-box"></i> View Containers
        </a>
    </div>
</div>

<!-- Statistics Carousel -->
<div class="mb-4">
    <div class="owl-carousel owl-theme stats-carousel">
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-primary"><i class="bi bi-box-seam"></i></div>
                <div class="stat-value"><?= count($cargo_items) ?></div>
                <div class="stat-label">Total Cargo</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-info"><i class="bi bi-people"></i></div>
                <div class="stat-value"><?= count(array_unique(array_column($cargo_items, 'customer_id'))) ?></div>
                <div class="stat-label">Customers</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-success"><i class="bi bi-currency-dollar"></i></div>
                <div class="stat-value">$<?= number_format(array_sum(array_column($cargo_items, 'total_usd')), 0) ?></div>
                <div class="stat-label">Total Value</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-warning"><i class="bi bi-rulers"></i></div>
                <div class="stat-value"><?= number_format(array_sum(array_column($cargo_items, 'total_cbm')), 2) ?></div>
                <div class="stat-label">Total CBM</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-secondary"><i class="bi bi-clock-history"></i></div>
                <div class="stat-value">
                    <?php
                    $pendingCount = count(array_filter($cargo_items, function ($c) {
                        return $c['status'] == 'PENDING';
                    }));
                    echo $pendingCount;
                    ?>
                </div>
                <div class="stat-label">Pending</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-danger"><i class="bi bi-check-circle"></i></div>
                <div class="stat-value">
                    <?php
                    $receivedCount = count(array_filter($cargo_items, function ($c) {
                        return $c['status'] == 'RECEIVED';
                    }));
                    echo $receivedCount;
                    ?>
                </div>
                <div class="stat-label">Received</div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <div class="filter-title">
        <i class="bi bi-funnel"></i> Filter Cargo
    </div>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label small">Status</label>
            <select id="filterStatus" class="form-select form-select-sm">
                <option value="all">All Status</option>
                <option value="PENDING">Pending</option>
                <option value="SHIPPED">Shipped</option>
                <option value="ARRIVED">Arrived</option>
                <option value="DELIVERED">Delivered</option>
                <option value="RECEIVED">Received</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Customer</label>
            <select id="filterCustomer" class="form-select form-select-sm">
                <option value="all">All Customers</option>
                <?php
                $uniqueCustomers = array_unique(array_column($cargo_items, 'customer_id'));
                foreach ($uniqueCustomers as $custId):
                    $cust = current(array_filter($cargo_items, function ($item) use ($custId) {
                        return $item['customer_id'] == $custId;
                    }));
                    if ($cust):
                ?>
                    <option value="<?= $custId ?>"><?= $cust['customer_name'] ?></option>
                <?php endif; endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Date Range</label>
            <select id="filterDate" class="form-select form-select-sm">
                <option value="all">All Time</option>
                <option value="today">Today</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Search</label>
            <input type="text" id="filterSearch" class="form-control form-control-sm" placeholder="Cargo No, Description...">
        </div>
    </div>
    <div class="mt-3 text-end">
        <button id="clearFilters" class="btn btn-sm btn-outline-secondary clear-filter">
            <i class="bi bi-x-circle"></i> Clear All Filters
        </button>
    </div>
</div>

<!-- Cargo Table -->
<div class="table-container">
    <div class="table-responsive">
        <table class="table data-table" id="cargoTable">
            <thead>
                <tr>
                    <th>CARGO NO</th>
                    <th>CONTAINER</th>
                    <th>CUSTOMER</th>
                    <th>DESCRIPTION</th>
                    <th>QTY</th>
                    <th>CBM</th>
                    <th>TOTAL CBM</th>
                    <th>TOTAL USD</th>
                    <th>PAID</th>
                    <th>BALANCE</th>
                    <th>STATUS</th>
                    <th>CREATED</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cargo_items as $item): ?>
                    <tr data-status="<?= $item['status'] ?>" data-customer="<?= $item['customer_id'] ?>" data-created="<?= $item['created_at'] ?>">
                        <td><span class="cargo-number"><?= $item['cargo_no'] ?></span></td>
                        <td><a href="<?= base_url('containers/view/' . $item['container_id']) ?>" class="text-decoration-none"><?= $item['container_no'] ?? 'N/A' ?></a></td>
                        <td><strong><?= strtoupper($item['customer_name'] ?? 'N/A') ?></strong><br><small class="text-muted">ID: <?= $item['customer_id'] ?></small></td>
                        <td><?= $item['description'] ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($item['cbm'], 3) ?> m³</a>
                        <td><?= number_format($item['total_cbm'], 3) ?> m³</a>
                        <td><strong>$<?= number_format($item['total_usd'], 2) ?></strong></a>
                        <td class="text-success"><strong>$<?= number_format($item['total_paid'] ?? 0, 2) ?></strong><?php if (($item['total_paid'] ?? 0) > 0): ?><br><small class="text-muted"><?= round((($item['total_paid'] ?? 0) / $item['total_usd']) * 100, 1) ?>%</small><?php endif; ?></a>
                        <td class="<?= ($item['total_usd'] - ($item['total_paid'] ?? 0)) > 0 ? 'text-danger' : 'text-success' ?>"><strong>$<?= number_format($item['total_usd'] - ($item['total_paid'] ?? 0), 2) ?></strong><?php if (($item['total_usd'] - ($item['total_paid'] ?? 0)) <= 0): ?><br><small><i class="bi bi-check-circle"></i> Fully Paid</small><?php endif; ?></a>
                        <td>
                            <select class="form-select form-select-sm cargo-status-select" data-id="<?= $item['id'] ?>" data-current-status="<?= $item['status'] ?>" style="min-width: 130px;">
                                <option value="<?= $item['status'] ?>" selected>
                                    <?php
                                    $statusIcon = match ($item['status']) {
                                        'PENDING' => '⏳',
                                        'SHIPPED' => '🚢',
                                        'ARRIVED' => '✅',
                                        'DELIVERED' => '📦',
                                        'RECEIVED' => '✔️',
                                        default => '📋'
                                    };
                                    echo $statusIcon . ' ' . $item['status'];
                                    ?>
                                </option>
                                <option disabled>──────────</option>
                                <?php
                                if (isset($cargoModel)) {
                                    $allowedNext = $cargoModel->getAllowedNextStatuses($item['status']);
                                    foreach ($allowedNext as $next):
                                        $nextIcon = match ($next) {
                                            'PENDING' => '⏳',
                                            'SHIPPED' => '🚢',
                                            'ARRIVED' => '✅',
                                            'DELIVERED' => '📦',
                                            'RECEIVED' => '✔️',
                                            default => '➡️'
                                        };
                                ?>
                                    <option value="<?= $next ?>"><?= $nextIcon ?> <?= $next ?></option>
                                <?php
                                    endforeach;
                                }
                                ?>
                            </select>
                            <?php if (isset($cargoModel) && $cargoModel->isFinalStatus($item['status'])): ?>
                                <small class="text-muted d-block">Final status</small>
                            <?php endif; ?>
                        </a>
                        <td><?= date('M d, Y', strtotime($item['created_at'])) ?></a>
                        <td>
                            <div class="action-buttons">
                                <a href="<?= base_url('cargo/show/' . $item['id']) ?>" class="btn btn-outline-clean" title="View Details"><i class="bi bi-eye"></i></a>
                                <a href="<?= base_url('cargo/edit/' . $item['id']) ?>" class="btn btn-outline-clean" title="Edit"><i class="bi bi-pencil"></i></a>
                                <a href="<?= base_url('payments/create/' . $item['customer_id']) ?>" class="btn btn-outline-clean" title="Record Payment" style="color: #28a745;"><i class="bi bi-cash-stack"></i></a>
                                <button onclick="viewPricing(<?= $item['id'] ?>, '<?= $item['cargo_no'] ?>')" class="btn btn-outline-clean" title="View Pricing Details"><i class="bi bi-currency-dollar"></i></button>
                                <?php if (session()->get('role') == 'admin'): ?>
                                    <button onclick="confirmDelete('<?= base_url('cargo/delete/' . $item['id']) ?>', '<?= $item['cargo_no'] ?>')" class="btn btn-outline-clean" title="Delete"><i class="bi bi-trash"></i></button>
                                <?php endif; ?>
                            </div>
                        </a>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot style="background: #f8f9fa;">
                <tr>
                    <th colspan="7" class="text-end">GRAND TOTALS:</th>
                    <th>$<?= number_format(array_sum(array_column($cargo_items, 'total_usd')), 2) ?></th>
                    <th>$<?= number_format(array_sum(array_column($cargo_items, 'total_paid')), 2) ?></th>
                    <th>$<?= number_format(array_sum(array_column($cargo_items, 'balance')), 2) ?></th>
                    <th colspan="3"></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Pricing Modal -->
<div class="modal fade" id="pricingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-currency-dollar"></i> Pricing Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="pricingModalBody">Loading...</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('.stats-carousel').owlCarousel({
        loop: true, margin: 15, nav: false, dots: true, autoplay: true, autoplayTimeout: 4000, autoplayHoverPause: true,
        responsive: { 0: { items: 2 }, 576: { items: 3 }, 768: { items: 4 }, 1000: { items: 6 } }
    });

    var table = $('#cargoTable').DataTable({
        order: [[0, 'desc']], pageLength: 10, responsive: true,
        language: { search: "Search:", lengthMenu: "Show _MENU_ entries", info: "Showing _START_ to _END_ of _TOTAL_ entries", emptyTable: "No cargo items found" }
    });

    function applyFilters() {
        var status = $('#filterStatus').val(), customer = $('#filterCustomer').val(), dateRange = $('#filterDate').val(), searchTerm = $('#filterSearch').val().toLowerCase();
        $.fn.dataTable.ext.search = [];
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            var row = table.row(dataIndex).node(), rowStatus = $(row).data('status'), rowCustomer = $(row).data('customer'), rowCreated = $(row).data('created'), rowText = $(row).text().toLowerCase();
            if (status !== 'all' && rowStatus !== status) return false;
            if (customer !== 'all' && rowCustomer != customer) return false;
            if (dateRange !== 'all') {
                var createdDate = new Date(rowCreated), today = new Date(); today.setHours(0, 0, 0, 0);
                if (dateRange === 'today' && createdDate.toDateString() !== today.toDateString()) return false;
                if (dateRange === 'week') { var weekAgo = new Date(today); weekAgo.setDate(today.getDate() - 7); if (createdDate < weekAgo) return false; }
                if (dateRange === 'month' && (createdDate.getMonth() !== today.getMonth() || createdDate.getFullYear() !== today.getFullYear())) return false;
            }
            if (searchTerm !== '' && !rowText.includes(searchTerm)) return false;
            return true;
        });
        table.draw();
    }

    $('#filterStatus, #filterCustomer, #filterDate, #filterSearch').on('change keyup', applyFilters);
    $('#clearFilters').click(function() { $('#filterStatus, #filterCustomer, #filterDate').val('all'); $('#filterSearch').val(''); applyFilters(); });
    applyFilters();

    $(document).on('change', '.cargo-status-select', function() {
        var select = $(this), cargoId = select.data('id'), newStatus = select.val(), currentStatus = select.data('current-status');
        if (newStatus === currentStatus) { Swal.fire('Info', 'No change in status', 'info'); select.val(currentStatus); return; }
        Swal.fire({
            title: 'Change Status?', text: 'Update cargo status to ' + newStatus + '?', icon: 'question', showCancelButton: true, confirmButtonColor: '#3085d6', confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url("cargo/updateStatus") ?>/' + cargoId, type: 'POST',
                    data: { status: newStatus, <?= csrf_token() ?>: '<?= csrf_hash() ?>' }, dataType: 'json',
                    success: function(response) {
                        if (response.success) { Swal.fire('Updated!', response.message, 'success'); setTimeout(() => location.reload(), 1000); }
                        else { Swal.fire('Error', response.message, 'error'); select.val(currentStatus); }
                    },
                    error: function() { Swal.fire('Error', 'Failed to update status', 'error'); select.val(currentStatus); }
                });
            } else { select.val(currentStatus); }
        });
    });
});

function viewPricing(cargoId, cargoNo) {
    $.ajax({
        url: '<?= base_url("cargo/getPricing") ?>/' + cargoId, type: 'GET', dataType: 'json',
        success: function(response) {
            if (response.success) {
                let html = '<div class="text-center mb-3"><h5>Cargo: <strong class="text-primary">' + cargoNo + '</strong></h5></div>';
                html += '<div class="row mb-3"><div class="col-6 text-center"><div class="alert alert-info"><small>Total Amount</small><h5 class="mb-0">$' + parseFloat(response.cargo_total).toFixed(2) + '</h5></div></div>';
                html += '<div class="col-6 text-center"><div class="alert alert-success"><small>Total Paid</small><h5 class="mb-0">$' + parseFloat(response.total_paid).toFixed(2) + '</h5></div></div></div>';
                html += '<div class="text-center mb-3"><div class="alert ' + (response.balance > 0 ? 'alert-warning' : 'alert-success') + '"><strong>Remaining Balance: $' + parseFloat(response.balance).toFixed(2) + '</strong></div></div>';
                html += '<hr><h6>Pricing Details:</h6><table class="table table-bordered"><thead class="table-light"><tr><th>Unit Price (USD)</th><th class="text-end">Amount (USD)</th></tr></thead><tbody>';
                let total = 0;
                response.pricing.forEach(function(item) {
                    total += parseFloat(item.amount_usd);
                    html += '<tr><td>$' + parseFloat(item.unit_price_usd).toFixed(3) + '</td><td class="text-end">$' + parseFloat(item.amount_usd).toFixed(2) + '</td></tr>';
                });
                html += '</tbody><tfoot class="table-primary"><tr><th>Total</th><th class="text-end"><strong>$' + total.toFixed(2) + '</strong></th></td></tfoot></table>';
                $('#pricingModalBody').html(html);
                $('#pricingModal').modal('show');
            } else { Swal.fire('Error', 'Failed to load pricing details', 'error'); }
        },
        error: function() { Swal.fire('Error', 'Failed to load pricing details', 'error'); }
    });
}

function confirmDelete(url, itemName) {
    Swal.fire({ title: 'Delete Cargo?', text: 'Delete cargo ' + itemName + '?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Yes' })
        .then((result) => { if (result.isConfirmed) window.location.href = url; });
}
</script>
<?= $this->endSection() ?>