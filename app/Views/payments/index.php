<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Payment Management<?= $this->endSection() ?>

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
        overflow: hidden;
        border: 1px solid #e9ecef;
    }
    .data-table {
        width: 100%;
        margin-bottom: 0;
    }
    .data-table thead th {
        background: #f8f9fa;
        font-weight: 600;
        font-size: 12px;
        padding: 14px 12px;
        border-bottom: 2px solid #dee2e6;
    }
    .data-table tbody td {
        padding: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }
    .data-table tbody tr:hover {
        background: #f8f9fa;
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
    
    .balance-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .balance-positive {
        background: #fee2e2;
        color: #dc2626;
    }
    .balance-zero {
        background: #dcfce7;
        color: #16a34a;
    }
    
    @media (max-width: 768px) {
        .data-table thead {
            display: none;
        }
        .data-table tbody td {
            display: block;
            padding: 10px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-receipt"></i> Payment Management</h2>
        <p class="text-muted mb-0">Track and manage customer payments against cargo</p>
    </div>
    <div>
        <a href="<?= base_url('payments/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Record Payment
        </a>
    </div>
</div>

<!-- Statistics Carousel -->
<div class="mb-4">
    <div class="owl-carousel owl-theme stats-carousel">
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-primary"><i class="bi bi-receipt"></i></div>
                <div class="stat-value"><?= count($payments) ?></div>
                <div class="stat-label">Total Transactions</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-success"><i class="bi bi-currency-dollar"></i></div>
                <div class="stat-value">$<?= number_format($total_payments, 2) ?></div>
                <div class="stat-label">Total Collected</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-info"><i class="bi bi-people"></i></div>
                <div class="stat-value">
                    <?php 
                        $uniqueCustomers = array_unique(array_column($payments, 'customer_id'));
                        echo count($uniqueCustomers);
                    ?>
                </div>
                <div class="stat-label">Unique Customers</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-warning"><i class="bi bi-calendar"></i></div>
                <div class="stat-value">
                    <?php 
                        $todayPayments = array_filter($payments, function($p) { 
                            return date('Y-m-d', strtotime($p['payment_date'])) == date('Y-m-d'); 
                        });
                        echo count($todayPayments);
                    ?>
                </div>
                <div class="stat-label">Today's Payments</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-secondary"><i class="bi bi-cash-stack"></i></div>
                <div class="stat-value">
                    <?php 
                        $cashPayments = array_filter($payments, function($p) { 
                            return $p['payment_method'] == 'CASH'; 
                        });
                        echo count($cashPayments);
                    ?>
                </div>
                <div class="stat-label">Cash Payments</div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <div class="filter-title">
        <i class="bi bi-funnel"></i> Filter Payments
    </div>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label small">Payment Method</label>
            <select id="filterMethod" class="form-select form-select-sm">
                <option value="all">All Methods</option>
                <option value="CASH">Cash</option>
                <option value="BANK TRANSFER">Bank Transfer</option>
                <option value="CHECK">Check</option>
                <option value="MOBILE MONEY">Mobile Money</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Customer</label>
            <select id="filterCustomer" class="form-select form-select-sm">
                <option value="all">All Customers</option>
                <?php
                $uniqueCustomers = array_unique(array_column($payments, 'customer_id'));
                foreach ($uniqueCustomers as $custId):
                    $cust = current(array_filter($payments, function ($item) use ($custId) {
                        return $item['customer_id'] == $custId; 
                    }));
                    if($cust):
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
                <option value="year">This Year</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Search</label>
            <input type="text" id="filterSearch" class="form-control form-control-sm" placeholder="Receipt No, Customer, Reference...">
        </div>
    </div>
    <div class="mt-3 text-end">
        <button id="clearFilters" class="btn btn-sm btn-outline-secondary clear-filter">
            <i class="bi bi-x-circle"></i> Clear All Filters
        </button>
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
                    <th>Amount Paid</th>
                    <th>Cargo Total</th>
                    <th>Balance</th>
                    <th>Method</th>
                    <th>Reference</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($payments as $payment): ?>
                <tr data-method="<?= $payment['payment_method'] ?>" data-customer="<?= $payment['customer_id'] ?>" data-date="<?= $payment['payment_date'] ?>">
                    <td><strong>#<?= $payment['id'] ?></strong></td>
                    <td><?= date('d M Y', strtotime($payment['payment_date'])) ?></td>
                    <td>
                        <strong><?= $payment['customer_name'] ?></strong><br>
                        <small class="text-muted">ID: <?= $payment['customer_id'] ?></small>
                    </td>
                    <td>
                        <code><?= $payment['cargo_no'] ?? '-' ?></code>
                        <?php if(!empty($payment['cargo_id'])): ?>
                            <br><a href="<?= base_url('cargo/show/' . $payment['cargo_id']) ?>" class="small">View Cargo</a>
                        <?php endif; ?>
                    </td>
                    <td><?= $payment['container_no'] ?? '-' ?></td>
                    <td><strong class="text-success">$<?= number_format($payment['amount_paid'], 2) ?></strong></td>
                    <td><strong class="text-primary">$<?= number_format($payment['cargo_total'] ?? 0, 2) ?></strong></td>
                    <td>
                        <?php 
                            $remaining = ($payment['cargo_total']) - ($payment['cargo_paid']);
                            $remainingClass = $remaining > 0 ? 'balance-positive' : 'balance-zero';
                        ?>
                        <span class="balance-badge <?= $remainingClass ?>">
                            $<?= number_format($remaining, 2) ?>
                        </span>
                        <?php if($remaining <= 0): ?>
                            <br><small class="text-success"><i class="bi bi-check-circle"></i> Fully Paid</small>
                        <?php endif; ?>
                    </td>
                    <td><?= $payment['payment_method'] ?></td>
                    <td><?= $payment['reference_no'] ?? '-' ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="<?= base_url('payments/receipt/' . $payment['id']) ?>" class="btn btn-outline-clean" title="Receipt">
                                <i class="bi bi-receipt"></i>
                            </a>
                            <a href="<?= base_url('payments/edit/' . $payment['id']) ?>" class="btn btn-outline-clean" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if(session()->get('role') == 'admin'): ?>
                            <button onclick="confirmDelete('<?= base_url('payments/delete/' . $payment['id']) ?>', 'Payment #<?= $payment['id'] ?>')" class="btn btn-outline-clean" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot style="background: #f8f9fa;">
                <tr>
                    <th colspan="5" class="text-end">TOTALS:</th>
                    <th><strong>$<?= number_format($total_payments, 2) ?></strong></th>
                    <th colspan="5"></th>
                </tr>
            </tfoot>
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
            1000: { items: 5 }
        }
    });

    // Initialize DataTable
    var table = $('#paymentsTable').DataTable({
        order: [[1, 'desc']],
        pageLength: 10,
        responsive: true,
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            emptyTable: "No payments found"
        }
    });

    // Custom filtering function
    function applyFilters() {
        var method = $('#filterMethod').val();
        var customer = $('#filterCustomer').val();
        var dateRange = $('#filterDate').val();
        var searchTerm = $('#filterSearch').val().toLowerCase();

        $.fn.dataTable.ext.search = [];

        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            var row = table.row(dataIndex).node();
            var rowMethod = $(row).data('method');
            var rowCustomer = $(row).data('customer');
            var rowDate = $(row).data('date');
            var rowText = $(row).text().toLowerCase();

            if (method !== 'all' && rowMethod !== method) return false;
            if (customer !== 'all' && rowCustomer != customer) return false;

            if (dateRange !== 'all') {
                var paymentDate = new Date(rowDate);
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if (dateRange === 'today' && paymentDate.toDateString() !== today.toDateString()) return false;
                if (dateRange === 'week') {
                    var weekAgo = new Date(today);
                    weekAgo.setDate(today.getDate() - 7);
                    if (paymentDate < weekAgo) return false;
                }
                if (dateRange === 'month' && (paymentDate.getMonth() !== today.getMonth() || paymentDate.getFullYear() !== today.getFullYear())) return false;
                if (dateRange === 'year' && paymentDate.getFullYear() !== today.getFullYear()) return false;
            }
            
            if (searchTerm !== '' && !rowText.includes(searchTerm)) return false;
            return true;
        });

        table.draw();
    }

    $('#filterMethod, #filterCustomer, #filterDate, #filterSearch').on('change keyup', applyFilters);
    
    $('#clearFilters').click(function() {
        $('#filterMethod, #filterCustomer, #filterDate').val('all');
        $('#filterSearch').val('');
        applyFilters();
    });
    
    applyFilters();
});

function confirmDelete(url, itemName) {
    Swal.fire({
        title: 'Delete Payment?',
        text: `Delete ${itemName}? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) window.location.href = url;
    });
}
</script>
<?= $this->endSection() ?>