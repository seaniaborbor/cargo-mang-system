<?php

namespace App\Controllers;

use App\Models\ContainerModel;
use App\Models\CustomerModel;
use App\Models\CargoItemModel;
use App\Models\PaymentModel;
use App\Models\ActivityLogModel;

class Dashboard extends BaseController
{
    private $containerModel;
    private $customerModel;
    private $cargoModel;
    private $paymentModel;
    private $activityModel;

    public function __construct()
    {
        $this->containerModel = new ContainerModel();
        $this->customerModel = new CustomerModel();
        $this->cargoModel = new CargoItemModel();
        $this->paymentModel = new PaymentModel();
        $this->activityModel = new ActivityLogModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();

        // ============================================
        // FINANCIAL READINGS
        // ============================================

        // Get date range of payments
        $dateRangeSql = "SELECT MIN(payment_date) as first_payment, MAX(payment_date) as last_payment FROM payments";
        $query = $db->query($dateRangeSql);
        $dateRange = $query->getRow();

        $firstPayment = $dateRange->first_payment ? new \DateTime($dateRange->first_payment) : null;
        $lastPayment = $dateRange->last_payment ? new \DateTime($dateRange->last_payment) : null;

        // Calculate data range in months
        $dataRangeMonths = 0;
        if ($firstPayment && $lastPayment) {
            $interval = $firstPayment->diff($lastPayment);
            $dataRangeMonths = ($interval->y * 12) + $interval->m;
        }

        // Determine chart grouping based on data range
        if ($dataRangeMonths < 1 && $firstPayment && $lastPayment) {
            $daysDiff = $firstPayment->diff($lastPayment)->days;
            if ($daysDiff < 30) {
                $chartType = 'daily';
            } else {
                $chartType = 'monthly';
            }
        } elseif ($dataRangeMonths >= 1 && $dataRangeMonths <= 12) {
            $chartType = 'monthly';
        } else {
            $chartType = 'monthly';
        }

        // Get chart data based on type
        if ($chartType == 'daily') {
            $chartSql = "SELECT 
                        DATE(payment_date) as period,
                        DATE_FORMAT(payment_date, '%d %b') as period_label,
                        COALESCE(SUM(amount_paid), 0) as total
                    FROM payments
                    WHERE payment_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                    GROUP BY DATE(payment_date)
                    ORDER BY payment_date ASC";

            $query = $db->query($chartSql);
            $chartData = $query->getResultArray();

            $periods = array_column($chartData, 'period_label');
            $revenues = array_column($chartData, 'total');
            $xAxisLabel = 'Date';
        } else {
            $chartSql = "SELECT 
                        DATE_FORMAT(payment_date, '%M %Y') as period,
                        DATE_FORMAT(payment_date, '%Y-%m') as period_sort,
                        COALESCE(SUM(amount_paid), 0) as total
                    FROM payments
                    WHERE payment_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                    GROUP BY DATE_FORMAT(payment_date, '%Y-%m')
                    ORDER BY period_sort ASC";

            $query = $db->query($chartSql);
            $chartData = $query->getResultArray();

            $periods = array_column($chartData, 'period');
            $revenues = array_column($chartData, 'total');
            $xAxisLabel = 'Month';
        }

        // Total Revenue (all time)
        $revenueSql = "SELECT COALESCE(SUM(amount_paid), 0) as total FROM payments";
        $query = $db->query($revenueSql);
        $totalRevenue = $query->getRow()->total ?? 0;

        // Revenue - This Month
        $revenueMonthSql = "SELECT COALESCE(SUM(amount_paid), 0) as total FROM payments WHERE MONTH(payment_date) = MONTH(CURDATE()) AND YEAR(payment_date) = YEAR(CURDATE())";
        $query = $db->query($revenueMonthSql);
        $revenueThisMonth = $query->getRow()->total ?? 0;

        // Revenue - Last Month
        $revenueLastMonthSql = "SELECT COALESCE(SUM(amount_paid), 0) as total FROM payments WHERE MONTH(payment_date) = MONTH(CURDATE() - INTERVAL 1 MONTH) AND YEAR(payment_date) = YEAR(CURDATE() - INTERVAL 1 MONTH)";
        $query = $db->query($revenueLastMonthSql);
        $revenueLastMonth = $query->getRow()->total ?? 0;

        // Revenue - Today
        $revenueTodaySql = "SELECT COALESCE(SUM(amount_paid), 0) as total FROM payments WHERE DATE(payment_date) = CURDATE()";
        $query = $db->query($revenueTodaySql);
        $revenueToday = $query->getRow()->total ?? 0;

        // Revenue - This Week
        $revenueWeekSql = "SELECT COALESCE(SUM(amount_paid), 0) as total FROM payments WHERE YEARWEEK(payment_date) = YEARWEEK(CURDATE())";
        $query = $db->query($revenueWeekSql);
        $revenueThisWeek = $query->getRow()->total ?? 0;

        // Outstanding Balance
        $outstandingSql = "SELECT COALESCE(SUM(total_outstanding), 0) as total FROM customers";
        $query = $db->query($outstandingSql);
        $totalOutstanding = $query->getRow()->total ?? 0;

        // Total Payments Count
        $paymentsCountSql = "SELECT COUNT(*) as count FROM payments";
        $query = $db->query($paymentsCountSql);
        $totalPayments = $query->getRow()->count ?? 0;

        // Average Payment Amount
        $avgPaymentSql = "SELECT COALESCE(AVG(amount_paid), 0) as avg FROM payments";
        $query = $db->query($avgPaymentSql);
        $avgPayment = $query->getRow()->avg ?? 0;

        // Largest Payment
        $largestPaymentSql = "SELECT COALESCE(MAX(amount_paid), 0) as max FROM payments";
        $query = $db->query($largestPaymentSql);
        $largestPayment = $query->getRow()->max ?? 0;

        // ============================================
        // CONTAINER READINGS
        // ============================================

        $totalContainers = $this->containerModel->countAll();
        $activeContainers = $this->containerModel->where('status !=', 'DELIVERED')->where('status !=', 'DEPARTED')->countAllResults();
        $containersInTransit = $this->containerModel->where('status', 'IN TRANSIT')->countAllResults();
        $containersArrived = $this->containerModel->where('status', 'ARRIVED')->countAllResults();
        $containersDelivered = $this->containerModel->where('status', 'DELIVERED')->countAllResults();

        // Containers arriving soon (next 7 days)
        $arrivingSoonSql = "SELECT COUNT(*) as count FROM containers WHERE eta BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND status NOT IN ('ARRIVED', 'DELIVERED')";
        $query = $db->query($arrivingSoonSql);
        $arrivingSoon = $query->getRow()->count ?? 0;

        // Overdue containers
        $overdueSql = "SELECT COUNT(*) as count FROM containers WHERE eta < CURDATE() AND status NOT IN ('ARRIVED', 'DELIVERED')";
        $query = $db->query($overdueSql);
        $overdueContainers = $query->getRow()->count ?? 0;

        // ============================================
        // CARGO READINGS
        // ============================================

        $totalCargo = $this->cargoModel->countAll();
        $pendingCargo = $this->cargoModel->where('status', 'PENDING')->countAllResults();
        $shippedCargo = $this->cargoModel->where('status', 'SHIPPED')->countAllResults();
        $receivedCargo = $this->cargoModel->where('status', 'RECEIVED')->countAllResults();

        // Total Cargo Value
        $cargoValueSql = "SELECT COALESCE(SUM(total_usd), 0) as total FROM cargo_items";
        $query = $db->query($cargoValueSql);
        $totalCargoValue = $query->getRow()->total ?? 0;

        // ============================================
        // CUSTOMER READINGS
        // ============================================

        $totalCustomers = $this->customerModel->countAll();
        $customersWithBalance = $this->customerModel->where('total_outstanding >', 0)->countAllResults();
        $customersFullyPaid = $totalCustomers - $customersWithBalance;

        // ============================================
        // RECENT ACTIVITIES
        // ============================================

        $recentActivities = $this->activityModel
            ->select('activity_logs.*, users.username')
            ->join('users', 'users.id = activity_logs.user_id', 'left')
            ->orderBy('activity_logs.created_at', 'DESC')
            ->findAll(10);

        // ============================================
        // RECENT PAYMENTS
        // ============================================

        $recentPaymentsSql = "SELECT 
                            payments.*,
                            customers.customer_name,
                            cargo_items.cargo_no
                        FROM payments
                        LEFT JOIN customers ON customers.id = payments.customer_id
                        LEFT JOIN cargo_items ON cargo_items.id = payments.cargo_id
                        ORDER BY payments.created_at DESC
                        LIMIT 5";

        $query = $db->query($recentPaymentsSql);
        $recentPayments = $query->getResultArray();

        // ============================================
        // RECENT CONTAINERS
        // ============================================

        $recentContainers = $this->containerModel
            ->orderBy('created_at', 'DESC')
            ->findAll(5);

        // ============================================
        // CALCULATE PERCENTAGE CHANGES
        // ============================================

        $revenueChange = $revenueLastMonth > 0 ? round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1) : 0;

        // Get date range info for display
        $dateInfo = $this->getDateRangeInfo();

        $data = [
            'title' => 'Dashboard',
            // Financial Stats
            'totalRevenue' => $totalRevenue,
            'revenueThisMonth' => $revenueThisMonth,
            'revenueToday' => $revenueToday,
            'revenueThisWeek' => $revenueThisWeek,
            'totalOutstanding' => $totalOutstanding,
            'totalPayments' => $totalPayments,
            'avgPayment' => $avgPayment,
            'largestPayment' => $largestPayment,
            'revenueChange' => $revenueChange,

            // Container Stats
            'totalContainers' => $totalContainers,
            'activeContainers' => $activeContainers,
            'containersInTransit' => $containersInTransit,
            'containersArrived' => $containersArrived,
            'containersDelivered' => $containersDelivered,
            'arrivingSoon' => $arrivingSoon,
            'overdueContainers' => $overdueContainers,

            // Cargo Stats
            'totalCargo' => $totalCargo,
            'pendingCargo' => $pendingCargo,
            'shippedCargo' => $shippedCargo,
            'receivedCargo' => $receivedCargo,
            'totalCargoValue' => $totalCargoValue,

            // Customer Stats
            'totalCustomers' => $totalCustomers,
            'customersWithBalance' => $customersWithBalance,
            'customersFullyPaid' => $customersFullyPaid,

            // Chart Data
            'chartPeriods' => json_encode($periods),
            'chartRevenues' => json_encode($revenues),
            'chartType' => $chartType,
            'xAxisLabel' => $xAxisLabel,
            'dateRangeInfo' => $dateInfo,

            // Recent Data
            'recentActivities' => $recentActivities,
            'recentPayments' => $recentPayments,
            'recentContainers' => $recentContainers
        ];

        return view('dashboard/index', $data);
    }

    private function getDateRangeInfo()
    {
        $db = \Config\Database::connect();

        $sql = "SELECT MIN(payment_date) as first_date, MAX(payment_date) as last_date FROM payments";
        $query = $db->query($sql);
        $result = $query->getRow();

        if (!$result->first_date) {
            return 'No payment data available';
        }

        $firstDate = new \DateTime($result->first_date);
        $lastDate = new \DateTime($result->last_date);
        $interval = $firstDate->diff($lastDate);

        $years = $interval->y;
        $months = $interval->m;
        $days = $interval->d;

        if ($years > 0) {
            return "Data range: {$years} year(s), {$months} month(s)";
        } elseif ($months > 0) {
            return "Data range: {$months} month(s), {$days} day(s)";
        } else {
            return "Data range: {$days} day(s)";
        }
    }

    public function getStats()
    {
        // AJAX endpoint for real-time updates
        $db = \Config\Database::connect();

        $revenueTodaySql = "SELECT COALESCE(SUM(amount_paid), 0) as total FROM payments WHERE DATE(payment_date) = CURDATE()";
        $query = $db->query($revenueTodaySql);
        $revenueToday = $query->getRow()->total ?? 0;

        $revenueMonthSql = "SELECT COALESCE(SUM(amount_paid), 0) as total FROM payments WHERE MONTH(payment_date) = MONTH(CURDATE()) AND YEAR(payment_date) = YEAR(CURDATE())";
        $query = $db->query($revenueMonthSql);
        $revenueMonth = $query->getRow()->total ?? 0;

        $outstandingSql = "SELECT COALESCE(SUM(total_outstanding), 0) as total FROM customers";
        $query = $db->query($outstandingSql);
        $outstanding = $query->getRow()->total ?? 0;

        $arrivingSoonSql = "SELECT COUNT(*) as count FROM containers WHERE eta BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND status NOT IN ('ARRIVED', 'DELIVERED')";
        $query = $db->query($arrivingSoonSql);
        $arrivingSoon = $query->getRow()->count ?? 0;

        return $this->response->setJSON([
            'revenueToday' => $revenueToday,
            'revenueMonth' => $revenueMonth,
            'outstanding' => $outstanding,
            'arrivingSoon' => $arrivingSoon
        ]);
    }
}