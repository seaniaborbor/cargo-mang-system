<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\CustomerModel;
use App\Models\ContainerModel;
use App\Models\CargoItemModel;

class Payments extends BaseController
{
    private $paymentModel;
    private $customerModel;
    private $containerModel;
    private $cargoModel;

    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->customerModel = new CustomerModel();
        $this->containerModel = new ContainerModel();
        $this->cargoModel = new CargoItemModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();

        $payments = $this->paymentModel->getPaymentsWithDetails();

        // Add cargo total and remaining balance for each payment
        foreach ($payments as &$payment) {
            if (!empty($payment['cargo_id'])) {
                // Get cargo total
                $cargoSql = "SELECT total_usd FROM cargo_items WHERE id = ?";
                $cargoQuery = $db->query($cargoSql, [$payment['cargo_id']]);
                $cargo = $cargoQuery->getRowArray();
                $payment['cargo_total'] = $cargo['total_usd'] ?? 0;

                // Get total paid for this cargo
                $paidSql = "SELECT COALESCE(SUM(amount_paid), 0) as total_paid FROM payments WHERE cargo_id = ?";
                $paidQuery = $db->query($paidSql, [$payment['cargo_id']]);
                $payment['cargo_paid'] = $paidQuery->getRow()->total_paid ?? 0;
            } else {
                $payment['cargo_total'] = 0;
                $payment['cargo_paid'] = $payment['amount_paid'];
            }
        }

        $data = [
            'title' => 'Payment Management',
            'payments' => $payments,
            'total_payments' => array_sum(array_column($payments, 'amount_paid'))
        ];

        return view('payments/index', $data);
    }

    public function create($customer_id = null)
    {
        // Get customers with outstanding balance
        $customers = $this->customerModel
            ->where('total_outstanding >', 0)
            ->orWhere('total_outstanding IS NULL')
            ->orderBy('customer_name', 'ASC')
            ->findAll();

        // If customer is selected, get their unpaid cargo items
        $unpaidCargos = [];
        if ($customer_id) {
            $unpaidCargos = $this->cargoModel
                ->select('cargo_items.*, containers.container_no, customers.customer_name')
                ->join('containers', 'containers.id = cargo_items.container_id')
                ->join('customers', 'customers.id = cargo_items.customer_id')
                ->where('cargo_items.customer_id', $customer_id)
                ->where('cargo_items.total_usd >', 0)
                ->orderBy('cargo_items.created_at', 'DESC')
                ->findAll();
        }

        $data = [
            'title' => 'Record Payment',
            'customers' => $customers,
            'unpaid_cargos' => $unpaidCargos,
            'selected_customer' => $customer_id
        ];

        return view('payments/create', $data);
    }

  public function getUnpaidCargos()
{
    $customer_id = $this->request->getGet('customer_id');
    $db = \Config\Database::connect();
    
    $sql = "SELECT 
                cargo_items.id, 
                cargo_items.cargo_no, 
                cargo_items.description, 
                cargo_items.total_usd, 
                containers.container_no,
                COALESCE((SELECT SUM(amount_paid) FROM payments WHERE cargo_id = cargo_items.id), 0) as total_paid
            FROM cargo_items
            LEFT JOIN containers ON containers.id = cargo_items.container_id
            WHERE cargo_items.customer_id = ? AND cargo_items.total_usd > 0
            HAVING total_paid < total_usd
            ORDER BY cargo_items.created_at DESC";
    
    $query = $db->query($sql, [$customer_id]);
    $cargos = $query->getResultArray();
    
    return $this->response->setJSON($cargos);
}

    public function store()
    {
        $rules = [
            'customer_id' => 'required',
            'cargo_id' => 'required',
            'amount_paid' => 'required|numeric|greater_than[0]',
            'payment_date' => 'required|valid_date',
            'payment_method' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $db = \Config\Database::connect();

        // Get the cargo details
        $sql = "SELECT * FROM cargo_items WHERE id = ?";
        $query = $db->query($sql, [$this->request->getPost('cargo_id')]);
        $cargo = $query->getRowArray();

        if (!$cargo) {
            return redirect()->back()->with('error', 'Invalid cargo selected')->withInput();
        }

        // Calculate total paid so far for this cargo
        $paidSql = "SELECT COALESCE(SUM(amount_paid), 0) as total_paid FROM payments WHERE cargo_id = ?";
        $paidQuery = $db->query($paidSql, [$cargo['id']]);
        $totalPaid = $paidQuery->getRow()->total_paid ?? 0;

        $remainingBalance = $cargo['total_usd'] - $totalPaid;
        $amountPaid = $this->request->getPost('amount_paid');

        // Validation: Cannot pay more than remaining balance
        if ($amountPaid > $remainingBalance) {
            return redirect()->back()->with('error', "Payment amount ($" . number_format($amountPaid, 2) . ") exceeds remaining balance ($" . number_format($remainingBalance, 2) . "). Maximum allowed: $" . number_format($remainingBalance, 2))->withInput();
        }

        // Generate unique reference number
        $reference_no = $this->generateReferenceNumber();

        // Insert payment
        $insertSql = "INSERT INTO payments 
                    (customer_id, container_id, cargo_id, amount_paid, payment_date, payment_method, reference_no, notes, received_by, created_at) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $db->query($insertSql, [
            $this->request->getPost('customer_id'),
            $cargo['container_id'],
            $this->request->getPost('cargo_id'),
            $amountPaid,
            $this->request->getPost('payment_date'),
            $this->request->getPost('payment_method'),
            $reference_no,
            $this->request->getPost('notes'),
            session()->get('user_id')
        ]);

        // Update customer outstanding balance
        $this->updateCustomerOutstanding($this->request->getPost('customer_id'));

        // Calculate new remaining balance after payment
        $newRemaining = $remainingBalance - $amountPaid;
        $statusMessage = $newRemaining == 0 ? "Cargo is now fully paid!" : "Payment recorded. Remaining balance: $" . number_format($newRemaining, 2);

        $this->logActivity('PAYMENT_CREATED', "Recorded payment of $" . $amountPaid . " for cargo: " . $cargo['cargo_no']);

        return redirect()->to('/payments')->with('success', 'Payment recorded successfully. Reference: ' . $reference_no . '. ' . $statusMessage);
    }

    /**
     * Generate unique payment reference number
     * Format: INV-YYYYMMDD-XXXX (e.g., INV-20260422-0001)
     */
    private function generateReferenceNumber()
    {
        $date = date('Ymd');

        // Get the last payment for today
        $lastPayment = $this->paymentModel
            ->like('reference_no', "INV-{$date}-", 'after')
            ->orderBy('id', 'DESC')
            ->first();

        if ($lastPayment && !empty($lastPayment['reference_no'])) {
            $lastNumber = intval(substr($lastPayment['reference_no'], -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "INV-{$date}-{$newNumber}";
    }

    public function edit($id)
    {
        $db = \Config\Database::connect();

        // Get payment details
        $sql = "SELECT * FROM payments WHERE id = ?";
        $query = $db->query($sql, [$id]);
        $payment = $query->getRowArray();

        if (!$payment) {
            return redirect()->to('/payments')->with('error', 'Payment not found');
        }

        // Get cargo details
        $sql = "SELECT * FROM cargo_items WHERE id = ?";
        $query = $db->query($sql, [$payment['cargo_id']]);
        $cargo = $query->getRowArray();

        // Get all customers for dropdown
        $sql = "SELECT * FROM customers ORDER BY customer_name ASC";
        $query = $db->query($sql);
        $customers = $query->getResultArray();

        $data = [
            'title' => 'Edit Payment',
            'payment' => $payment,
            'cargo' => $cargo,
            'customers' => $customers
        ];

        return view('payments/edit', $data);
    }

    public function update($id)
    {
        $db = \Config\Database::connect();

        // Get existing payment
        $sql = "SELECT * FROM payments WHERE id = ?";
        $query = $db->query($sql, [$id]);
        $payment = $query->getRowArray();

        if (!$payment) {
            return redirect()->to('/payments')->with('error', 'Payment not found');
        }

        $rules = [
            'customer_id' => 'required',
            'amount_paid' => 'required|numeric|greater_than[0]',
            'payment_date' => 'required|valid_date',
            'payment_method' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        // Get cargo details to check balance
        $cargoSql = "SELECT total_usd FROM cargo_items WHERE id = ?";
        $cargoQuery = $db->query($cargoSql, [$payment['cargo_id']]);
        $cargo = $cargoQuery->getRowArray();

        // Calculate total paid for this cargo excluding current payment
        $paidSql = "SELECT COALESCE(SUM(amount_paid), 0) as total_paid FROM payments WHERE cargo_id = ? AND id != ?";
        $paidQuery = $db->query($paidSql, [$payment['cargo_id'], $id]);
        $totalPaidExcludingCurrent = $paidQuery->getRow()->total_paid ?? 0;

        $cargoTotal = $cargo['total_usd'];
        $newAmountPaid = $this->request->getPost('amount_paid');
        $newTotalPaid = $totalPaidExcludingCurrent + $newAmountPaid;

        // Validation: Cannot pay more than cargo total
        if ($newTotalPaid > $cargoTotal) {
            $maxAllowed = $cargoTotal - $totalPaidExcludingCurrent;
            return redirect()->back()->with('error', "Payment amount ($" . number_format($newAmountPaid, 2) . ") would exceed cargo total. Maximum allowed: $" . number_format($maxAllowed, 2))->withInput();
        }

        // Update payment
        $updateSql = "UPDATE payments SET 
                    customer_id = ?,
                    amount_paid = ?,
                    payment_date = ?,
                    payment_method = ?,
                    notes = ?
                  WHERE id = ?";

        $db->query($updateSql, [
            $this->request->getPost('customer_id'),
            $newAmountPaid,
            $this->request->getPost('payment_date'),
            $this->request->getPost('payment_method'),
            $this->request->getPost('notes'),
            $id
        ]);

        // Update customer outstanding balances
        $this->updateCustomerOutstanding($payment['customer_id']);
        if ($payment['customer_id'] != $this->request->getPost('customer_id')) {
            $this->updateCustomerOutstanding($this->request->getPost('customer_id'));
        }

        $newRemaining = $cargoTotal - ($totalPaidExcludingCurrent + $newAmountPaid);
        $statusMessage = $newRemaining == 0 ? "Cargo is now fully paid!" : "Remaining balance: $" . number_format($newRemaining, 2);

        $this->logActivity('PAYMENT_UPDATED', "Updated payment ID: {$id}. {$statusMessage}");

        return redirect()->to('/payments')->with('success', 'Payment updated successfully. ' . $statusMessage);
    }

    public function delete($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->back()->with('error', 'Access denied. Only admins can delete payments.');
        }

        $payment = $this->paymentModel->find($id);
        if (!$payment) {
            return redirect()->to('/payments')->with('error', 'Payment not found');
        }

        $customer_id = $payment['customer_id'];

        $this->paymentModel->delete($id);

        // Update customer outstanding balance
        $this->updateCustomerOutstanding($customer_id);

        $this->logActivity('PAYMENT_DELETED', "Deleted payment ID: {$id}");

        return redirect()->to('/payments')->with('success', 'Payment deleted successfully');
    }

    public function receipt($id)
    {
        $db = \Config\Database::connect();

        $sql = "SELECT 
                payments.*, 
                customers.customer_name, 
                customers.phone, 
                customers.email, 
                customers.address, 
                containers.container_no, 
                cargo_items.cargo_no, 
                cargo_items.description as cargo_description
            FROM payments
            LEFT JOIN customers ON customers.id = payments.customer_id
            LEFT JOIN containers ON containers.id = payments.container_id
            LEFT JOIN cargo_items ON cargo_items.id = payments.cargo_id
            WHERE payments.id = ?";

        $query = $db->query($sql, [$id]);
        $payment = $query->getRowArray();

        if (!$payment) {
            return redirect()->to('/payments')->with('error', 'Payment not found');
        }

        // Get company settings for print
        $companySettings = getAllCompanySettings();

        $data = [
            'title' => 'Payment Receipt',
            'payment' => $payment,
            'company' => $companySettings
        ];

        return view('payments/receipt', $data);
    }

    private function updateCustomerOutstanding($customer_id)
    {
        // Get all cargo for this customer
        $cargoItems = $this->cargoModel->where('customer_id', $customer_id)->findAll();
        $total_cargo_value = array_sum(array_column($cargoItems, 'total_usd'));

        // Get all payments for this customer
        $payments = $this->paymentModel->where('customer_id', $customer_id)->findAll();
        $total_paid = array_sum(array_column($payments, 'amount_paid'));

        $outstanding = $total_cargo_value - $total_paid;

        $this->customerModel->update($customer_id, ['total_outstanding' => $outstanding]);
    }
}