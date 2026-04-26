<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Customer Management<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .filter-section {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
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
        font-size: 12px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .customer-table-container {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .customer-table {
        margin-bottom: 0;
    }
    .customer-table thead th {
        background: #f8f9fa;
        color: #2c3e50;
        font-weight: 600;
        font-size: 13px;
        padding: 14px 12px;
        border-bottom: 2px solid #dee2e6;
    }
    .customer-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
    }
    .customer-table tbody tr:hover {
        background: #f8f9fa;
    }
    .outstanding-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }
    .outstanding-high {
        background: #fee2e2;
        color: #dc3545;
    }
    .outstanding-low {
        background: #fff3e0;
        color: #ff9800;
    }
    .outstanding-zero {
        background: #e8f5e9;
        color: #4caf50;
    }
    .customer-name {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 2px;
    }
    .customer-id {
        font-size: 10px;
        color: #6c757d;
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
        .customer-table thead {
            display: none;
        }
        .customer-table tbody td {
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
        <h2 class="mb-1"><i class="bi bi-people"></i> Customer Management</h2>
        <p class="text-muted mb-0">Manage all customers and track their shipments</p>
    </div>
    <div>
        <a href="<?= base_url('customers/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Customer
        </a>
    </div>
</div>

<!-- Statistics Carousel -->
<div class="mb-4">
    <div class="owl-carousel owl-theme stats-carousel">
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-primary"><i class="bi bi-people"></i></div>
                <div class="stat-value"><?= count($customers) ?></div>
                <div class="stat-label">Total Customers</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-warning"><i class="bi bi-exclamation-triangle"></i></div>
                <div class="stat-value">
                    <?php 
                        $customersWithOutstanding = array_filter($customers, function($c) { 
                            return $c['total_outstanding'] > 0; 
                        });
                        echo count($customersWithOutstanding);
                    ?>
                </div>
                <div class="stat-label">With Balance</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-success"><i class="bi bi-check-circle"></i></div>
                <div class="stat-value">
                    <?php 
                        $customersPaid = array_filter($customers, function($c) { 
                            return $c['total_outstanding'] == 0; 
                        });
                        echo count($customersPaid);
                    ?>
                </div>
                <div class="stat-label">Fully Paid</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-danger"><i class="bi bi-currency-dollar"></i></div>
                <div class="stat-value">$<?= number_format(array_sum(array_column($customers, 'total_outstanding')), 0) ?></div>
                <div class="stat-label">Total Outstanding</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-info"><i class="bi bi-calendar-plus"></i></div>
                <div class="stat-value">
                    <?php 
                        $recentCustomers = array_filter($customers, function($c) { 
                            return strtotime($c['created_at']) > strtotime('-30 days'); 
                        });
                        echo count($recentCustomers);
                    ?>
                </div>
                <div class="stat-label">New (30 days)</div>
            </div>
        </div>
        <div class="stat-carousel-item">
            <div class="stat-card">
                <div class="stat-icon text-secondary"><i class="bi bi-building"></i></div>
                <div class="stat-value">
                    <?php 
                        $avgOutstanding = count($customers) > 0 ? array_sum(array_column($customers, 'total_outstanding')) / count($customers) : 0;
                        echo '$' . number_format($avgOutstanding, 0);
                    ?>
                </div>
                <div class="stat-label">Avg Balance</div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <div class="filter-title">
        <i class="bi bi-funnel"></i> Filter Customers
    </div>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label small">Outstanding Status</label>
            <select id="filterOutstanding" class="form-select form-select-sm">
                <option value="all">All Customers</option>
                <option value="has_balance">Has Outstanding Balance</option>
                <option value="no_balance">No Balance (Paid)</option>
                <option value="high_balance">High Balance (>$1000)</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Date Registered</label>
            <select id="filterDate" class="form-select form-select-sm">
                <option value="all">All Time</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
                <option value="year">This Year</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Search</label>
            <input type="text" id="filterSearch" class="form-control form-control-sm" placeholder="Name, Phone, Email...">
        </div>
    </div>
    <div class="mt-3 text-end">
        <button id="clearFilters" class="btn btn-sm btn-outline-secondary clear-filter">
            <i class="bi bi-x-circle"></i> Clear All Filters
        </button>
    </div>
</div>

<!-- Customer Table -->
<div class="customer-table-container p-2">
    <div class="table-responsive">
        <table class="table customer-table" id="customersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Contact</th>
                    <th>Outstanding Balance</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($customers as $customer): ?>
                <tr data-outstanding="<?= $customer['total_outstanding'] ?>" data-created="<?= $customer['created_at'] ?>">
                    <td><span class="customer-id">#<?= $customer['id'] ?></span></td>
                    <td>
                        <div class="customer-name"><?= $customer['customer_name'] ?></div>
                        <div class="customer-id">ID: <?= $customer['id'] ?></div>
                    </td>
                    <td>
                        <?php if($customer['phone']): ?>
                            <div><i class="bi bi-telephone small"></i> <?= $customer['phone'] ?></div>
                        <?php endif; ?>
                        <?php if($customer['email']): ?>
                            <div><i class="bi bi-envelope small"></i> <?= $customer['email'] ?></div>
                        <?php endif; ?>
                        <?php if(!$customer['phone'] && !$customer['email']): ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php 
                            $outstanding = $customer['total_outstanding'];
                            if ($outstanding > 1000):
                                $badgeClass = 'outstanding-high';
                            elseif ($outstanding > 0):
                                $badgeClass = 'outstanding-low';
                            else:
                                $badgeClass = 'outstanding-zero';
                            endif;
                        ?>
                        <span class="outstanding-badge <?= $badgeClass ?>">
                            $<?= number_format($outstanding, 2) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y', strtotime($customer['created_at'])) ?></td>
                    <td>
                        <div class="action-buttons">
                            <a href="<?= base_url('customers/view/' . $customer['id']) ?>" class="btn btn-sm btn-outline-info" title="View Details">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= base_url('customers/edit/' . $customer['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if(session()->get('role') == 'admin'): ?>
                            <button onclick="confirmDelete('<?= base_url('customers/delete/' . $customer['id']) ?>', '<?= $customer['customer_name'] ?>')" class="btn btn-sm btn-outline-danger" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                            <?php endif; ?>
                        </div>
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
    var table = $('#customersTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 10,
        responsive: true,
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ customers",
            emptyTable: "No customers found"
        }
    });
    
    // Custom filtering function
    function applyFilters() {
        var outstandingFilter = $('#filterOutstanding').val();
        var dateFilter = $('#filterDate').val();
        var searchTerm = $('#filterSearch').val().toLowerCase();
        
        $.fn.dataTable.ext.search = [];
        
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            var row = table.row(dataIndex).node();
            var outstanding = parseFloat($(row).data('outstanding'));
            var createdDate = new Date($(row).data('created'));
            var rowText = $(row).text().toLowerCase();
            
            // Outstanding filter
            if (outstandingFilter === 'has_balance' && outstanding <= 0) {
                return false;
            }
            if (outstandingFilter === 'no_balance' && outstanding > 0) {
                return false;
            }
            if (outstandingFilter === 'high_balance' && outstanding <= 1000) {
                return false;
            }
            
            // Date filter
            var today = new Date();
            today.setHours(0, 0, 0, 0);
            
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
    $('#filterOutstanding, #filterDate, #filterSearch').on('change keyup', function() {
        applyFilters();
    });
    
    // Clear all filters
    $('#clearFilters').click(function() {
        $('#filterOutstanding').val('all');
        $('#filterDate').val('all');
        $('#filterSearch').val('');
        applyFilters();
    });
});

function confirmDelete(url, customerName) {
    Swal.fire({
        title: 'Delete Customer?',
        text: `Delete customer "${customerName}"? This action cannot be undone.`,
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