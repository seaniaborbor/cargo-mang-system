<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Container Details<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .stat-carousel-item {
        padding: 5px;
    }
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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
        font-size: 13px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .container-info-grid {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .info-item {
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .info-item:last-child {
        border-bottom: none;
    }
    .info-label {
        font-size: 12px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .info-value {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
    }
    .cargo-table-container {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .cargo-table {
        margin-bottom: 0;
    }
    .cargo-table thead th {
        background: #f8f9fa;
        color: #2c3e50;
        font-weight: 600;
        font-size: 13px;
        padding: 12px;
        border-bottom: 2px solid #dee2e6;
    }
    .cargo-table tbody td {
        padding: 12px;
        vertical-align: middle;
    }
    .cargo-number {
        font-family: monospace;
        font-weight: 700;
        background: #f8f9fa;
        padding: 4px 8px;
        border-radius: 6px;
        display: inline-block;
        font-size: 13px;
    }
    .pricing-row-item {
        padding: 4px 0;
    }
    .pricing-row-item:first-child {
        padding-top: 0;
    }
    .pricing-row-item:last-child {
        padding-bottom: 0;
    }
    .status-select {
        min-width: 110px;
    }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    .balance-positive {
        color: #dc3545;
        font-weight: 600;
    }
    .balance-zero {
        color: #28a745;
        font-weight: 600;
    }
    .paid-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }
    .paid-partial {
        background: #fff3e0;
        color: #ff9800;
    }
    .paid-full {
        background: #dcfce7;
        color: #16a34a;
    }
    @media (max-width: 768px) {
        .stat-value {
            font-size: 22px;
        }
        .info-value {
            font-size: 14px;
        }
        .cargo-table thead {
            display: none;
        }
        .cargo-table tbody td {
            display: block;
            padding: 8px 12px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-box"></i> Container: <?= $container['container_no'] ?></h2>
        <p class="text-muted mb-0">Complete container and cargo information</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('containers/print/' . $container['id']) ?>" class="btn btn-outline-primary" target="_blank">
            <i class="bi bi-printer"></i> Print Container
        </a>
        <a href="<?= base_url('containers') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Containers
        </a>
    </div>
</div>

<!-- Container Information - Full Width Grid -->
<div class="container-info-grid">
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="info-item">
                <div class="info-label"><i class="bi bi-upc-scan"></i> Container No</div>
                <div class="info-value"><?= $container['container_no'] ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-item">
                <div class="info-label"><i class="bi bi-lock"></i> Seal No</div>
                <div class="info-value"><?= $container['seal_no'] ?? '-' ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-item">
                <div class="info-label"><i class="bi bi-calendar"></i> Loading Date</div>
                <div class="info-value"><?= date('d M Y', strtotime($container['loading_date'])) ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-item">
                <div class="info-label"><i class="bi bi-calendar-event"></i> ETA</div>
                <div class="info-value">
                    <?= date('d M Y', strtotime($container['eta'])) ?>
                    <?php if(strtotime($container['eta']) < strtotime('+7 days') && strtotime($container['eta']) > time()): ?>
                        <span class="badge bg-warning ms-1">Soon</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-item">
                <div class="info-label"><i class="bi bi-building"></i> Consignee</div>
                <div class="info-value"><?= $container['consignee_name'] ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-item">
                <div class="info-label"><i class="bi bi-telephone"></i> Telephone</div>
                <div class="info-value"><?= $container['tel'] ?? '-' ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-item">
                <div class="info-label"><i class="bi bi-geo-alt"></i> Destination</div>
                <div class="info-value"><?= $container['destination'] ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-item">
                <div class="info-label"><i class="bi bi-toggles"></i> Status</div>
                <div class="info-value">
                    <select id="statusSelect" class="form-select form-select-sm d-inline-block w-auto">
                        <option value="LOADING" <?= $container['status'] == 'LOADING' ? 'selected' : '' ?>>LOADING</option>
                        <option value="IN TRANSIT" <?= $container['status'] == 'IN TRANSIT' ? 'selected' : '' ?>>IN TRANSIT</option>
                        <option value="ARRIVED" <?= $container['status'] == 'ARRIVED' ? 'selected' : '' ?>>ARRIVED</option>
                        <option value="DELIVERED" <?= $container['status'] == 'DELIVERED' ? 'selected' : '' ?>>DELIVERED</option>
                        <option value="DEPARTED" <?= $container['status'] == 'DEPARTED' ? 'selected' : '' ?>>DEPARTED</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stat Cards as Carousel - Full Width -->
<div class="mb-4">
    <div class="owl-carousel owl-theme stats-carousel">
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-primary"><i class="bi bi-box"></i></div>
                <div class="stat-value"><?= count($cargo_items) ?></div>
                <div class="stat-label">Total Cargo Items</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-info"><i class="bi bi-people"></i></div>
                <div class="stat-value"><?= count(array_unique(array_column($cargo_items, 'customer_id'))) ?></div>
                <div class="stat-label">Unique Customers</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-success"><i class="bi bi-rulers"></i></div>
                <div class="stat-value"><?= number_format($container['total_cbm'], 2) ?> m³</div>
                <div class="stat-label">Total CBM</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-warning"><i class="bi bi-currency-dollar"></i></div>
                <div class="stat-value">$<?= number_format($container['total_amount'], 2) ?></div>
                <div class="stat-label">Total Amount</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-danger"><i class="bi bi-truck"></i></div>
                <div class="stat-value"><?= $container['status'] ?></div>
                <div class="stat-label">Current Status</div>
            </div>
        </div>
    </div>
</div>

<!-- Cargo Items Table -->
<div class="cargo-table-container">
    <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
        <h5 class="mb-0"><i class="bi bi-truck"></i> Cargo Items</h5>
        <a href="<?= base_url('cargo/add/' . $container['id']) ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Add Cargo
        </a>
    </div>
    
    <?php if(count($cargo_items) > 0): ?>
        <div class="table-responsive">
            <table class="table cargo-table">
                <thead>
                    <tr>
                        <th>CARGO NO</th>
                        <th>CUSTOMER</th>
                        <th>DESCRIPTION</th>
                        <th>QTY</th>
                        <th>CBM</th>
                        <th>UNIT PRICE</th>
                        <th>AMOUNT</th>
                        <th>TOTAL CBM</th>
                        <th>TOTAL USD</th>
                        <th>PAID</th>
                        <th>BALANCE</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cargo_items as $item): ?>
                        <?php 
                            $pricingCount = isset($item['pricing']) ? count($item['pricing']) : 1;
                            $rowspan = $pricingCount > 0 ? $pricingCount : 1;
                            $paidPercent = $item['total_usd'] > 0 ? round(($item['total_paid'] / $item['total_usd']) * 100, 1) : 0;
                        ?>
                        <tr>
                            <td rowspan="<?= $rowspan ?>"><span class="cargo-number"><?= $item['cargo_no'] ?></span></td>
                            <td rowspan="<?= $rowspan ?>">
                                <strong><?= $item['customer_name'] ?></strong><br>
                                <small class="text-muted">ID: <?= $item['customer_id'] ?></small>
                            </td>
                            <td rowspan="<?= $rowspan ?>"><?= $item['description'] ?></td>
                            <td rowspan="<?= $rowspan ?>"><?= $item['quantity'] ?></td>
                            <td rowspan="<?= $rowspan ?>"><?= number_format($item['cbm'], 3) ?></td>
                            
                            <?php if(isset($item['pricing']) && count($item['pricing']) > 0): ?>
                                <?php $first = true; ?>
                                <?php foreach($item['pricing'] as $price): ?>
                                    <?php if(!$first): ?>
                                        <tr>
                                    <?php endif; ?>
                                    <td class="pricing-row-item">$<?= number_format($price['unit_price_usd'], 3) ?></td>
                                    <td class="pricing-row-item">$<?= number_format($price['amount_usd'], 2) ?></td>
                                    <?php if($first): ?>
                                        <td rowspan="<?= $rowspan ?>"><?= number_format($item['total_cbm'], 3) ?></td>
                                        <td rowspan="<?= $rowspan ?>"><strong>$<?= number_format($item['total_usd'], 2) ?></strong></td>
                                        
                                        <!-- PAID Column -->
                                        <td rowspan="<?= $rowspan ?>">
                                            <strong>$<?= number_format($item['total_paid'] ?? 0, 2) ?></strong>
                                            <?php if($paidPercent > 0): ?>
                                                <br><small class="text-muted">(<?= $paidPercent ?>%)</small>
                                            <?php endif; ?>
                                            <?php if($paidPercent == 100): ?>
                                                <br><span class="paid-badge paid-full">Fully Paid</span>
                                            <?php elseif($paidPercent > 0): ?>
                                                <br><span class="paid-badge paid-partial">Partial</span>
                                            <?php endif; ?>
                                        </a>
                                        
                                        <!-- BALANCE Column -->
                                        <td rowspan="<?= $rowspan ?>" class="<?= ($item['balance'] ?? 0) > 0 ? 'balance-positive' : 'balance-zero' ?>">
                                            <strong>$<?= number_format($item['balance'] ?? 0, 2) ?></strong>
                                            <?php if(($item['balance'] ?? 0) <= 0): ?>
                                                <br><small><i class="bi bi-check-circle"></i> Paid</small>
                                            <?php endif; ?>
                                        </a>
                                        
                                        <td rowspan="<?= $rowspan ?>">
                                            <select class="form-select form-select-sm status-select cargo-status-select" data-id="<?= $item['id'] ?>">
                                                <option value="PENDING" <?= $item['status'] == 'PENDING' ? 'selected' : '' ?>>PENDING</option>
                                                <option value="SHIPPED" <?= $item['status'] == 'SHIPPED' ? 'selected' : '' ?>>SHIPPED</option>
                                                <option value="ARRIVED" <?= $item['status'] == 'ARRIVED' ? 'selected' : '' ?>>ARRIVED</option>
                                                <option value="DELIVERED" <?= $item['status'] == 'DELIVERED' ? 'selected' : '' ?>>DELIVERED</option>
                                                <option value="RECEIVED" <?= $item['status'] == 'RECEIVED' ? 'selected' : '' ?>>RECEIVED</option>
                                            </select>
                                        </a>
                                        <td rowspan="<?= $rowspan ?>">
                                            <div class="d-flex gap-1">
                                                <a href="<?= base_url('cargo/edit/' . $item['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="<?= base_url('payments/create/' . $item['customer_id']) ?>" class="btn btn-sm btn-outline-success" title="Record Payment">
                                                    <i class="bi bi-cash-stack"></i>
                                                </a>
                                                <?php if(session()->get('role') == 'admin'): ?>
                                                <button onclick="confirmDelete('<?= base_url('cargo/delete/' . $item['id']) ?>', '<?= $item['cargo_no'] ?>')" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                                <?php endif; ?>
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                    <?php $first = false; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <td>-</a>
                                <td>-</a>
                                <td><?= number_format($item['total_cbm'], 3) ?></a>
                                <td><strong>$<?= number_format($item['total_usd'], 2) ?></strong></a>
                                
                                <!-- PAID Column -->
                                <td>
                                    <strong>$<?= number_format($item['total_paid'] ?? 0, 2) ?></strong>
                                    <?php if($paidPercent > 0): ?>
                                        <br><small>(<?= $paidPercent ?>%)</small>
                                    <?php endif; ?>
                                </a>
                                
                                <!-- BALANCE Column -->
                                <td class="<?= ($item['balance'] ?? 0) > 0 ? 'balance-positive' : 'balance-zero' ?>">
                                    <strong>$<?= number_format($item['balance'] ?? 0, 2) ?></strong>
                                </a>
                                
                                <td>
                                    <select class="form-select form-select-sm status-select cargo-status-select" data-id="<?= $item['id'] ?>">
                                        <option value="PENDING" <?= $item['status'] == 'PENDING' ? 'selected' : '' ?>>PENDING</option>
                                        <option value="SHIPPED" <?= $item['status'] == 'SHIPPED' ? 'selected' : '' ?>>SHIPPED</option>
                                        <option value="ARRIVED" <?= $item['status'] == 'ARRIVED' ? 'selected' : '' ?>>ARRIVED</option>
                                        <option value="DELIVERED" <?= $item['status'] == 'DELIVERED' ? 'selected' : '' ?>>DELIVERED</option>
                                        <option value="RECEIVED" <?= $item['status'] == 'RECEIVED' ? 'selected' : '' ?>>RECEIVED</option>
                                    </select>
                                </a>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= base_url('cargo/edit/' . $item['id']) ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('payments/create/' . $item['customer_id']) ?>" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-cash-stack"></i>
                                        </a>
                                    </div>
                                </a>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot style="background: #f8f9fa;">
                    <tr>
                        <th colspan="8" class="text-end">CONTAINER TOTALS:</th>
                        <th><?= number_format($total_cargo_cbm, 3) ?> m³</th>
                        <th>$<?= number_format($total_cargo_amount, 2) ?></th>
                        <th>$<?= number_format(array_sum(array_column($cargo_items, 'total_paid')), 2) ?></th>
                        <th>$<?= number_format(array_sum(array_column($cargo_items, 'balance')), 2) ?></th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-inbox" style="font-size: 48px; color: #dee2e6;"></i>
            <h5 class="mt-3">No Cargo Items</h5>
            <p class="text-muted">This container has no cargo items yet.</p>
            <a href="<?= base_url('cargo/add/' . $container['id']) ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add First Cargo
            </a>
        </div>
    <?php endif; ?>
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
            1000: { items: 5 }
        }
    });
});

// Container Status Change
$('#statusSelect').change(function() {
    var newStatus = $(this).val();
    Swal.fire({
        title: 'Change Status?',
        text: 'Update container status to ' + newStatus + '?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url("containers/updateStatus/" . $container["id"]) ?>',
                type: 'POST',
                data: { status: newStatus, <?= csrf_token() ?>: '<?= csrf_hash() ?>' },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Updated!', 'Container status updated', 'success');
                        setTimeout(() => location.reload(), 1000);
                    }
                }
            });
        } else {
            $('#statusSelect').val('<?= $container['status'] ?>');
        }
    });
});

// Cargo Status Change
$('.cargo-status-select').change(function() {
    var select = $(this);
    var cargoId = select.data('id');
    var newStatus = select.val();
    
    Swal.fire({
        title: 'Change Status?',
        text: 'Update cargo status to ' + newStatus + '?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url("cargo/updateStatus") ?>/' + cargoId,
                type: 'POST',
                data: { status: newStatus, <?= csrf_token() ?>: '<?= csrf_hash() ?>' },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Updated!', 'Cargo status updated', 'success');
                        setTimeout(() => location.reload(), 1000);
                    }
                }
            });
        } else {
            location.reload();
        }
    });
});

function confirmDelete(url, itemName) {
    Swal.fire({
        title: 'Delete Cargo?',
        text: 'Delete cargo ' + itemName + '?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>
<?= $this->endSection() ?>