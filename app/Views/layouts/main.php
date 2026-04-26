<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?= $this->renderSection('title') ?> | Shipping Cargo Management</title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Owl Carousel CSS & JS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- DataTables CSS & JS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Custom CSS -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            overflow-x: hidden;
        }
        
        /* Modern Windows 10 Style Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100%;
            width: 260px;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar.collapsed {
            width: 70px;
        }
        
        .sidebar .logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar.collapsed .logo span {
            display: none;
        }
        
        .sidebar .logo h3 {
            font-size: 1.3rem;
            margin: 0;
        }
        
        .sidebar.collapsed .logo h3 {
            font-size: 1.5rem;
        }
        
        .sidebar .nav-links {
            padding: 20px 0;
            list-style: none;
        }
        
        .sidebar .nav-links li {
            margin: 8px 0;
        }
        
        .sidebar .nav-links a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #e0e0e0;
            text-decoration: none;
            transition: all 0.3s;
            border-radius: 8px;
            margin: 0 10px;
        }
        
        .sidebar .nav-links a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar .nav-links a.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .sidebar .nav-links i {
            font-size: 1.3rem;
            min-width: 30px;
        }
        
        .sidebar.collapsed .nav-links span {
            display: none;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }
        
        .main-content.expanded {
            margin-left: 70px;
        }
        
        /* Top Navbar */
        .top-navbar {
            background: white;
            padding: 12px 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        .toggle-sidebar {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #333;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #667eea;
        }
        
        /* Cards Style */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        /* Content Area */
        .content-area {
            padding: 25px;
        }
        
        /* Page Header */
        .page-header {
            margin-bottom: 25px;
        }
        
        .page-header h2 {
            font-size: 1.8rem;
            font-weight: 600;
            color: #1a1a2e;
        }
        
        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        /* Status Badges */
        .status-loading { background: #ffc107; color: #000; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
        .status-intransit { background: #17a2b8; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
        .status-arrived { background: #28a745; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
        .status-delivered { background: #6c757d; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            .sidebar .logo span,
            .sidebar .nav-links span {
                display: none;
            }
            .main-content {
                margin-left: 70px;
            }
        }
    </style>
    
    <?= $this->renderSection('styles') ?>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="logo">
        <h3><i class="bi bi-box-seam"></i> <span>ShipCargo</span></h3>
    </div>
    <ul class="nav-links">
        <li><a href="<?= base_url('dashboard') ?>" class="<?= service('uri')->getSegment(1) == 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
        </a></li>
        <li><a href="<?= base_url('containers') ?>" class="<?= service('uri')->getSegment(1) == 'containers' ? 'active' : '' ?>">
            <i class="bi bi-box"></i> <span>Containers</span>
        </a></li>
        <li><a href="<?= base_url('customers') ?>" class="<?= service('uri')->getSegment(1) == 'customers' ? 'active' : '' ?>">
            <i class="bi bi-people"></i> <span>Customers</span>
        </a></li>
        <li><a href="<?= base_url('cargo') ?>" class="<?= service('uri')->getSegment(1) == 'cargo' ? 'active' : '' ?>">
            <i class="bi bi-truck"></i> <span>Cargo</span>
        </a></li>
        <li><a href="<?= base_url('payments') ?>" class="<?= service('uri')->getSegment(1) == 'payments' ? 'active' : '' ?>">
            <i class="bi bi-currency-dollar"></i> <span>Payments</span>
        </a></li>
        <li><a href="<?= base_url('reports') ?>" class="<?= service('uri')->getSegment(1) == 'reports' ? 'active' : '' ?>">
            <i class="bi bi-graph-up"></i> <span>Reports</span>
        </a></li>

        <?php if (session()->get('role') == 'admin'): ?>
            <li><a href="<?= base_url('users') ?>" class="<?= service('uri')->getSegment(1) == 'users' ? 'active' : '' ?>">
                <i class="bi bi-person-badge"></i> <span>Users</span>
            </a></li>
            <li><a href="<?= base_url('activity') ?>" class="<?= service('uri')->getSegment(1) == 'activity' ? 'active' : '' ?>">
                <i class="bi bi-clock-history"></i> <span>Activity Log</span>
            </a></li>
        <?php endif; ?>

        <li><a href="<?= base_url('auth/profile') ?>" class="<?= service('uri')->getSegment(1) == 'auth' && service('uri')->getSegment(2) == 'profile' ? 'active' : '' ?>">
            <i class="bi bi-person-circle"></i> <span>My Profile</span>
        </a></li>
        
        <?php if (session()->get('role') == 'admin'): ?>
            <li><a href="<?= base_url('settings') ?>" class="<?= service('uri')->getSegment(1) == 'settings' ? 'active' : '' ?>">
                <i class="bi bi-gear"></i> <span>Settings</span>
            </a></li>
            <li><a href="<?= base_url('guide') ?>" class="<?= service('uri')->getSegment(1) == 'guide' ? 'active' : '' ?>">
                <i class="bi bi-book"></i> <span>User Guide</span>
            </a></li>
        <?php endif; ?>
        
        <li><a href="<?= base_url('auth/logout') ?>">
            <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
        </a></li>
    </ul>
</div>

<div class="main-content" id="mainContent">
    <div class="top-navbar">
        <button class="toggle-sidebar" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>
        <div class="user-info dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                <?php 
                    $profilePic = session()->get('profile_picture');
                    if(!empty($profilePic) && file_exists(FCPATH . 'uploads/profile_pictures/' . $profilePic)): 
                ?>
                    <img src="<?= base_url('uploads/profile_pictures/' . $profilePic) ?>" class="user-avatar" alt="Profile">
                <?php else: ?>
                    <i class="bi bi-person-circle" style="font-size: 28px; color: #667eea;"></i>
                <?php endif; ?>
                <span><?= session()->get('username') ?? 'User' ?></span>
                <small class="text-muted">(<?= session()->get('role') ?? 'role' ?>)</small>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?= base_url('auth/profile') ?>"><i class="bi bi-person"></i> My Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </div>
    </div>

    <div class="content-area">
        <?= $this->renderSection('content') ?>
    </div>
</div>

<!-- Custom JS -->
<script>
    // Sidebar Toggle
    document.getElementById('toggleSidebar').addEventListener('click', function () {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('expanded');

        // Save state to localStorage
        const isCollapsed = sidebar.classList.contains('collapsed');
        localStorage.setItem('sidebarCollapsed', isCollapsed);
    });

    // Load sidebar state
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
        document.getElementById('sidebar').classList.add('collapsed');
        document.getElementById('mainContent').classList.add('expanded');
    }

    // Global SweetAlert function
    function showToast(title, icon = 'success') {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
        Toast.fire({ title, icon });
    }

    function confirmDelete(url, itemName) {
        Swal.fire({
            title: 'Are you sure?',
            text: `You won't be able to revert this! Delete ${itemName}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>

<!-- SweetAlert for Session Messages -->
<?php if (session()->getFlashdata('success')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= session()->getFlashdata('success') ?>',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK',
            timer: 3000,
            timerProgressBar: true
        });
    </script>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?= session()->getFlashdata('error') ?>',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    </script>
<?php endif; ?>

<?php if (session()->getFlashdata('warning')): ?>
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Warning!',
            text: '<?= session()->getFlashdata('warning') ?>',
            confirmButtonColor: '#ff9800',
            confirmButtonText: 'OK'
        });
    </script>
<?php endif; ?>

<?php if (session()->getFlashdata('info')): ?>
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Information',
            text: '<?= session()->getFlashdata('info') ?>',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
    </script>
<?php endif; ?>

</body>
</html>