<?php

namespace App\Controllers;

use App\Models\ContainerModel;
use App\Models\CustomerModel;
use App\Models\CargoItemModel;
use App\Models\PaymentModel;

class Reports extends BaseController
{
    private $containerModel;
    private $customerModel;
    private $cargoModel;
    private $paymentModel;
    
    public function __construct()
    {
        $this->containerModel = new ContainerModel();
        $this->customerModel = new CustomerModel();
        $this->cargoModel = new CargoItemModel();
        $this->paymentModel = new PaymentModel();
    }
    
public function index()
{
    $db = \Config\Database::connect();
    
    // Get filter parameters
    $dateFrom = $this->request->getGet('date_from');
    $dateTo = $this->request->getGet('date_to');
    $containerStatus = $this->request->getGet('container_status');
    $customerId = $this->request->getGet('customer_id');
    $paymentMethod = $this->request->getGet('payment_method');
    
    // ============================================
    // 1. BUILD WHERE CONDITIONS FOR PAYMENTS
    // ============================================
    $paymentWhere = [];
    $paymentParams = [];
    
    if ($dateFrom && $dateFrom != '') {
        $paymentWhere[] = "DATE(payments.payment_date) >= ?";
        $paymentParams[] = $dateFrom;
    }
    if ($dateTo && $dateTo != '') {
        $paymentWhere[] = "DATE(payments.payment_date) <= ?";
        $paymentParams[] = $dateTo;
    }
    if ($customerId && $customerId != 'all') {
        $paymentWhere[] = "payments.customer_id = ?";
        $paymentParams[] = $customerId;
    }
    if ($paymentMethod && $paymentMethod != 'all') {
        $paymentWhere[] = "payments.payment_method = ?";
        $paymentParams[] = $paymentMethod;
    }
    
    $paymentWhereClause = !empty($paymentWhere) ? "WHERE " . implode(" AND ", $paymentWhere) : "";
    
    // ============================================
    // 2. BUILD WHERE CONDITIONS FOR CONTAINERS (only container status)
    // ============================================
    $containerWhere = [];
    $containerParams = [];
    
    if ($containerStatus && $containerStatus != 'all') {
        $containerWhere[] = "containers.status = ?";
        $containerParams[] = $containerStatus;
    }
    
    $containerWhereClause = !empty($containerWhere) ? "WHERE " . implode(" AND ", $containerWhere) : "";
    
    // ============================================
    // 3. TOTAL REVENUE (Filtered by date, customer, payment method)
    // ============================================
    $revenueSql = "SELECT COALESCE(SUM(amount_paid), 0) as total FROM payments $paymentWhereClause";
    $query = $db->query($revenueSql, $paymentParams);
    $totalRevenue = $query->getRow()->total ?? 0;
    
    // ============================================
    // 4. TOTAL PAYMENTS COUNT (Filtered by date, customer, payment method)
    // ============================================
    $paymentCountSql = "SELECT COUNT(*) as count FROM payments $paymentWhereClause";
    $query = $db->query($paymentCountSql, $paymentParams);
    $totalPayments = $query->getRow()->count ?? 0;
    
    // ============================================
    // 5. ACTIVE CUSTOMERS (Filtered by date, customer, payment method)
    // ============================================
    $customerCountSql = "SELECT COUNT(DISTINCT customer_id) as count FROM payments $paymentWhereClause";
    $query = $db->query($customerCountSql, $paymentParams);
    $totalCustomers = $query->getRow()->count ?? 0;
    
    // ============================================
    // 6. TOTAL CONTAINERS (Only filtered by container status - NOT by date)
    // Note: Containers don't have date filters, only status filter
    // ============================================
    $containerCountSql = "SELECT COUNT(*) as count FROM containers $containerWhereClause";
    $query = $db->query($containerCountSql, $containerParams);
    $totalContainers = $query->getRow()->count ?? 0;
    
    // ============================================
    // 7. TOTAL CARGO ITEMS (Filtered by container status)
    // Note: Cargo items are linked to containers, so filtered by container status
    // ============================================
    $cargoCountSql = "SELECT COUNT(cargo_items.id) as count 
                    FROM cargo_items
                    LEFT JOIN containers ON containers.id = cargo_items.container_id
                    $containerWhereClause";
    $query = $db->query($cargoCountSql, $containerParams);
    $totalCargo = $query->getRow()->count ?? 0;
    
    // ============================================
    // 8. RECENT PAYMENTS (Filtered by all payment filters)
    // ============================================
    $recentSql = "SELECT 
                    payments.*,
                    customers.customer_name,
                    cargo_items.cargo_no,
                    containers.container_no
                FROM payments
                LEFT JOIN customers ON customers.id = payments.customer_id
                LEFT JOIN cargo_items ON cargo_items.id = payments.cargo_id
                LEFT JOIN containers ON containers.id = payments.container_id
                $paymentWhereClause
                ORDER BY payments.payment_date DESC
                LIMIT 50";
    
    $query = $db->query($recentSql, $paymentParams);
    $recentPayments = $query->getResultArray();
    
    // ============================================
    // 9. ALL CUSTOMERS FOR FILTER DROPDOWN
    // ============================================
    $allCustomers = $this->customerModel->orderBy('customer_name', 'ASC')->findAll();
    
    // ============================================
    // 10. Calculate date range text for display
    // ============================================
    $dateRangeText = "All Time";
    if ($dateFrom && $dateTo) {
        $dateRangeText = date('d M Y', strtotime($dateFrom)) . " - " . date('d M Y', strtotime($dateTo));
    } elseif ($dateFrom) {
        $dateRangeText = "From " . date('d M Y', strtotime($dateFrom));
    } elseif ($dateTo) {
        $dateRangeText = "Until " . date('d M Y', strtotime($dateTo));
    }
    
    $data = [
        'title' => 'Reports Dashboard',
        // Stats that update with filters
        'totalContainers' => $totalContainers,
        'totalCustomers' => $totalCustomers,
        'totalCargo' => $totalCargo,
        'totalRevenue' => $totalRevenue,
        'totalPayments' => $totalPayments,
        'recentPayments' => $recentPayments,
        'allCustomers' => $allCustomers,
        // Preserve filter values for form
        'dateFrom' => $dateFrom,
        'dateTo' => $dateTo,
        'dateRangeText' => $dateRangeText,
        'selectedContainerStatus' => $containerStatus,
        'selectedCustomerId' => $customerId,
        'selectedPaymentMethod' => $paymentMethod
    ];

    // print_r($data);
    // exit();
    
    return view('reports/index', $data);
}
    public function revenue()
    {
        $db = \Config\Database::connect();
        
        $period = $this->request->getGet('period') ?? 'monthly';
        $year = $this->request->getGet('year') ?? date('Y');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        $customerId = $this->request->getGet('customer_id');
        $paymentMethod = $this->request->getGet('payment_method');
        
        // Build where conditions
        $whereConditions = [];
        $params = [];
        
        if ($dateFrom && $dateFrom != '') {
            $whereConditions[] = "DATE(payment_date) >= ?";
            $params[] = $dateFrom;
        }
        if ($dateTo && $dateTo != '') {
            $whereConditions[] = "DATE(payment_date) <= ?";
            $params[] = $dateTo;
        }
        if ($customerId && $customerId != 'all') {
            $whereConditions[] = "customer_id = ?";
            $params[] = $customerId;
        }
        if ($paymentMethod && $paymentMethod != 'all') {
            $whereConditions[] = "payment_method = ?";
            $params[] = $paymentMethod;
        }
        
        $whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";
        
        if ($period == 'daily') {
            $sql = "SELECT 
                        DATE(payment_date) as date,
                        SUM(amount_paid) as total,
                        COUNT(*) as count
                    FROM payments
                    $whereClause
                    GROUP BY DATE(payment_date)
                    ORDER BY date DESC";
            $query = $db->query($sql, $params);
        } elseif ($period == 'monthly') {
            $sql = "SELECT 
                        DATE_FORMAT(payment_date, '%M %Y') as month,
                        DATE_FORMAT(payment_date, '%Y-%m') as month_key,
                        SUM(amount_paid) as total,
                        COUNT(*) as count
                    FROM payments
                    $whereClause
                    GROUP BY DATE_FORMAT(payment_date, '%Y-%m')
                    ORDER BY month_key DESC";
            $query = $db->query($sql, $params);
        } else {
            $sql = "SELECT 
                        YEAR(payment_date) as year,
                        SUM(amount_paid) as total,
                        COUNT(*) as count
                    FROM payments
                    $whereClause
                    GROUP BY YEAR(payment_date)
                    ORDER BY year DESC";
            $query = $db->query($sql, $params);
        }
        
        $revenue = $query->getResultArray();
        
        $data = [
            'title' => 'Revenue Report',
            'revenue' => $revenue,
            'period' => $period,
            'year' => $year,
            'years' => range(date('Y'), date('Y') - 5),
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'selectedCustomerId' => $customerId,
            'selectedPaymentMethod' => $paymentMethod,
            'customers' => $this->customerModel->findAll()
        ];
        
        return view('reports/revenue', $data);
    }
    
    public function containers()
    {
        $db = \Config\Database::connect();
        
        $status = $this->request->getGet('status');
        
        $whereConditions = [];
        $params = [];
        
        if ($status && $status != 'all') {
            $whereConditions[] = "status = ?";
            $params[] = $status;
        }
        
        $whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";
        
        $sql = "SELECT 
                    container_no,
                    seal_no,
                    loading_date,
                    eta,
                    consignee_name,
                    destination,
                    status,
                    total_cbm,
                    total_amount
                FROM containers
                $whereClause
                ORDER BY created_at DESC";
        
        $query = $db->query($sql, $params);
        $containers = $query->getResultArray();
        
        // Status counts (filtered)
        $statusSql = "SELECT status, COUNT(*) as count FROM containers $whereClause GROUP BY status";
        $query = $db->query($statusSql, $params);
        $statusResults = $query->getResultArray();
        
        $statusCounts = [
            'LOADING' => 0,
            'IN TRANSIT' => 0,
            'ARRIVED' => 0,
            'DELIVERED' => 0,
            'DEPARTED' => 0
        ];
        
        foreach ($statusResults as $row) {
            $statusCounts[$row['status']] = $row['count'];
        }
        
        $data = [
            'title' => 'Container Report',
            'containers' => $containers,
            'statusCounts' => $statusCounts,
            'selectedStatus' => $status
        ];
        
        return view('reports/containers', $data);
    }
    
    public function customers()
    {
        $db = \Config\Database::connect();
        
        $minOutstanding = $this->request->getGet('min_outstanding');
        
        $whereConditions = [];
        $params = [];
        
        if ($minOutstanding && $minOutstanding != '') {
            $whereConditions[] = "total_outstanding >= ?";
            $params[] = $minOutstanding;
        } else {
            $whereConditions[] = "total_outstanding > 0";
        }
        
        $whereClause = "WHERE " . implode(" AND ", $whereConditions);
        
        $sql = "SELECT 
                    id,
                    customer_name,
                    phone,
                    email,
                    total_outstanding,
                    created_at
                FROM customers
                $whereClause
                ORDER BY total_outstanding DESC";
        
        $query = $db->query($sql, $params);
        $customers = $query->getResultArray();
        
        $totalOutstanding = array_sum(array_column($customers, 'total_outstanding'));
        
        $data = [
            'title' => 'Customer Outstanding Report',
            'customers' => $customers,
            'totalOutstanding' => $totalOutstanding,
            'minOutstanding' => $minOutstanding
        ];
        
        return view('reports/customers', $data);
    }
    
    public function payments()
    {
        $db = \Config\Database::connect();
        
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');
        $customerId = $this->request->getGet('customer_id');
        $paymentMethod = $this->request->getGet('payment_method');
        
        $whereConditions = [];
        $params = [];
        
        $whereConditions[] = "DATE(payments.payment_date) >= ?";
        $params[] = $startDate;
        $whereConditions[] = "DATE(payments.payment_date) <= ?";
        $params[] = $endDate;
        
        if ($customerId && $customerId != 'all') {
            $whereConditions[] = "payments.customer_id = ?";
            $params[] = $customerId;
        }
        if ($paymentMethod && $paymentMethod != 'all') {
            $whereConditions[] = "payments.payment_method = ?";
            $params[] = $paymentMethod;
        }
        
        $whereClause = "WHERE " . implode(" AND ", $whereConditions);
        
        $sql = "SELECT 
                    payments.*,
                    customers.customer_name,
                    cargo_items.cargo_no,
                    containers.container_no
                FROM payments
                LEFT JOIN customers ON customers.id = payments.customer_id
                LEFT JOIN cargo_items ON cargo_items.id = payments.cargo_id
                LEFT JOIN containers ON containers.id = payments.container_id
                $whereClause
                ORDER BY payments.payment_date DESC";
        
        $query = $db->query($sql, $params);
        $payments = $query->getResultArray();
        
        $totalPayments = array_sum(array_column($payments, 'amount_paid'));
        
        $data = [
            'title' => 'Payment Collection Report',
            'payments' => $payments,
            'totalPayments' => $totalPayments,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customers' => $this->customerModel->findAll(),
            'selectedCustomerId' => $customerId,
            'selectedPaymentMethod' => $paymentMethod
        ];
        
        return view('reports/payments', $data);
    }
    
    public function exportExcel($type)
    {
        helper('download');
        
        $db = \Config\Database::connect();
        
        // Get filter parameters from request
        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        $customerId = $this->request->getGet('customer_id');
        $paymentMethod = $this->request->getGet('payment_method');
        
        $whereConditions = [];
        $params = [];
        
        if ($dateFrom && $dateFrom != '') {
            $whereConditions[] = "DATE(payment_date) >= ?";
            $params[] = $dateFrom;
        }
        if ($dateTo && $dateTo != '') {
            $whereConditions[] = "DATE(payment_date) <= ?";
            $params[] = $dateTo;
        }
        if ($customerId && $customerId != 'all') {
            $whereConditions[] = "customer_id = ?";
            $params[] = $customerId;
        }
        if ($paymentMethod && $paymentMethod != 'all') {
            $whereConditions[] = "payment_method = ?";
            $params[] = $paymentMethod;
        }
        
        $whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";
        
        if ($type == 'payments') {
            $sql = "SELECT 
                        payments.id as receipt_no,
                        payments.payment_date,
                        customers.customer_name,
                        cargo_items.cargo_no,
                        containers.container_no,
                        payments.amount_paid,
                        payments.payment_method,
                        payments.reference_no
                    FROM payments
                    LEFT JOIN customers ON customers.id = payments.customer_id
                    LEFT JOIN cargo_items ON cargo_items.id = payments.cargo_id
                    LEFT JOIN containers ON containers.id = payments.container_id
                    $whereClause
                    ORDER BY payments.payment_date DESC";
            
            $query = $db->query($sql, $params);
            $data = $query->getResultArray();
            
            $filename = 'payment_report_' . date('Y-m-d') . '.csv';
            $content = "Receipt No,Date,Customer,Cargo No,Container,Amount,Method,Reference\n";
            
            foreach ($data as $row) {
                $content .= "\"{$row['receipt_no']}\",\"{$row['payment_date']}\",\"{$row['customer_name']}\",\"{$row['cargo_no']}\",\"{$row['container_no']}\",\"{$row['amount_paid']}\",\"{$row['payment_method']}\",\"{$row['reference_no']}\"\n";
            }
            
            return $this->response->download($filename, $content);
        }
        
        if ($type == 'customers') {
            $sql = "SELECT 
                        id,
                        customer_name,
                        phone,
                        email,
                        total_outstanding,
                        created_at
                    FROM customers
                    WHERE total_outstanding > 0
                    ORDER BY total_outstanding DESC";
            
            $query = $db->query($sql);
            $data = $query->getResultArray();
            
            $filename = 'customer_outstanding_' . date('Y-m-d') . '.csv';
            $content = "ID,Customer Name,Phone,Email,Outstanding Balance,Registered Date\n";
            
            foreach ($data as $row) {
                $content .= "\"{$row['id']}\",\"{$row['customer_name']}\",\"{$row['phone']}\",\"{$row['email']}\",\"{$row['total_outstanding']}\",\"{$row['created_at']}\"\n";
            }
            
            return $this->response->download($filename, $content);
        }
        
        if ($type == 'containers') {
            $status = $this->request->getGet('status');
            
            $containerWhere = [];
            $containerParams = [];
            
            if ($status && $status != 'all') {
                $containerWhere[] = "status = ?";
                $containerParams[] = $status;
            }
            
            $containerWhereClause = !empty($containerWhere) ? "WHERE " . implode(" AND ", $containerWhere) : "";
            
            $sql = "SELECT 
                        container_no,
                        seal_no,
                        loading_date,
                        eta,
                        consignee_name,
                        destination,
                        status,
                        total_cbm,
                        total_amount
                    FROM containers
                    $containerWhereClause
                    ORDER BY created_at DESC";
            
            $query = $db->query($sql, $containerParams);
            $data = $query->getResultArray();
            
            $filename = 'container_report_' . date('Y-m-d') . '.csv';
            $content = "Container No,Seal No,Loading Date,ETA,Consignee,Destination,Status,Total CBM,Total Amount\n";
            
            foreach ($data as $row) {
                $content .= "\"{$row['container_no']}\",\"{$row['seal_no']}\",\"{$row['loading_date']}\",\"{$row['eta']}\",\"{$row['consignee_name']}\",\"{$row['destination']}\",\"{$row['status']}\",\"{$row['total_cbm']}\",\"{$row['total_amount']}\"\n";
            }
            
            return $this->response->download($filename, $content);
        }
        
        if ($type == 'cargo') {
            $sql = "SELECT 
                        cargo_no,
                        containers.container_no,
                        customers.customer_name,
                        description,
                        quantity,
                        cbm,
                        total_cbm,
                        total_usd,
                        cargo_items.status,
                        cargo_items.created_at
                    FROM cargo_items
                    LEFT JOIN containers ON containers.id = cargo_items.container_id
                    LEFT JOIN customers ON customers.id = cargo_items.customer_id
                    ORDER BY cargo_items.created_at DESC";
            
            $query = $db->query($sql);
            $data = $query->getResultArray();
            
            $filename = 'cargo_report_' . date('Y-m-d') . '.csv';
            $content = "Cargo No,Container,Customer,Description,Quantity,CBM,Total CBM,Total USD,Status,Created Date\n";
            
            foreach ($data as $row) {
                $content .= "\"{$row['cargo_no']}\",\"{$row['container_no']}\",\"{$row['customer_name']}\",\"{$row['description']}\",\"{$row['quantity']}\",\"{$row['cbm']}\",\"{$row['total_cbm']}\",\"{$row['total_usd']}\",\"{$row['status']}\",\"{$row['created_at']}\"\n";
            }
            
            return $this->response->download($filename, $content);
        }
        
        return redirect()->back()->with('error', 'Invalid export type');
    }
}