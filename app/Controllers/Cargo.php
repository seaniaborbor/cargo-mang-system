<?php

namespace App\Controllers;

use App\Models\CargoItemModel;
use App\Models\CargoPricingModel;
use App\Models\ContainerModel;
use App\Models\CustomerModel;
use App\Models\PaymentModel;

class Cargo extends BaseController
{
    private $cargoModel;
    private $pricingModel;
    private $containerModel;
    private $customerModel;

    public function __construct()
    {
        $this->cargoModel = new CargoItemModel();
        $this->pricingModel = new CargoPricingModel();
        $this->containerModel = new ContainerModel();
        $this->customerModel = new CustomerModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();

        // Get all cargo items with container and customer info
        $cargoItems = $this->cargoModel
            ->select('cargo_items.*, containers.container_no, customers.customer_name, customers.id as customer_id')
            ->join('containers', 'containers.id = cargo_items.container_id')
            ->join('customers', 'customers.id = cargo_items.customer_id')
            ->orderBy('cargo_items.created_at', 'DESC')
            ->findAll();

        // Load pricing and calculate balance for each cargo item
        foreach ($cargoItems as &$item) {
            $item['pricing'] = $this->pricingModel->where('cargo_id', $item['id'])->findAll();

            // Get total payments made for this cargo
            $paymentSql = "SELECT COALESCE(SUM(amount_paid), 0) as total_paid FROM payments WHERE cargo_id = ?";
            $query = $db->query($paymentSql, [$item['id']]);
            $totalPaid = $query->getRow()->total_paid ?? 0;

            // Calculate balance
            $item['total_paid'] = $totalPaid;
            $item['balance'] = $item['total_usd'] - $totalPaid;
        }

        $data = [
            'title' => 'Cargo Log',
            'cargo_items' => $cargoItems
        ];

        return view('cargo/index', $data);
    }

    public function show($id)
    {
        $cargo = $this->cargoModel->getWithPricing($id);
        if (!$cargo) {
            return redirect()->to('/cargo')->with('error', 'Cargo not found');
        }

        $container = $this->containerModel->find($cargo['container_id']);
        $customer = $this->customerModel->find($cargo['customer_id']);

        // Get company settings for print
        $companySettings = getAllCompanySettings();

        $data = [
            'title' => 'Cargo Details',
            'cargo' => $cargo,
            'container' => $container,
            'customer' => $customer,
            'company' => $companySettings
        ];

        return view('cargo/show', $data);
    }

    public function add($container_id = null)
    {
        $container = $this->containerModel->find($container_id);
        if (!$container) {
            return redirect()->to('/containers')->with('error', 'Container not found');
        }

        $data = [
            'title' => 'Add Cargo to Container',
            'container' => $container,
            'customers' => $this->customerModel->orderBy('customer_name', 'ASC')->findAll()
        ];
        return view('cargo/add', $data);
    }

    public function store()
    {
        $rules = [
            'container_id' => 'required|numeric',
            'customer_id' => 'required|numeric',
            'cargo_no' => 'required',
            'description' => 'required',
            'quantity' => 'required',
            'cbm' => 'required|numeric',
            'total_cbm' => 'required|numeric',
            'total_usd' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        // Manual validation for arrays (since 'array' rule doesn't exist)
        $unitPrices = $this->request->getPost('unit_price_usd');
        $amounts = $this->request->getPost('amount_usd');

        if (empty($unitPrices) || empty($amounts)) {
            return redirect()->back()->with('error', 'At least one pricing row is required')->withInput();
        }

        // Check if at least one pricing row has values
        $hasValidPricing = false;
        for ($i = 0; $i < count($unitPrices); $i++) {
            if (!empty($unitPrices[$i]) && !empty($amounts[$i])) {
                $hasValidPricing = true;
                break;
            }
        }

        if (!$hasValidPricing) {
            return redirect()->back()->with('error', 'Please fill in at least one valid pricing row (Unit Price and Amount)')->withInput();
        }

        // Check if cargo_no already exists in this container
        $existing = $this->cargoModel
            ->where('container_id', $this->request->getPost('container_id'))
            ->where('cargo_no', $this->request->getPost('cargo_no'))
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Cargo number already exists in this container. Please use a unique number.')->withInput();
        }

        // Insert cargo item with manual cargo_no
        $cargoData = [
            'cargo_no' => $this->request->getPost('cargo_no'),
            'container_id' => $this->request->getPost('container_id'),
            'customer_id' => $this->request->getPost('customer_id'),
            'description' => strtoupper($this->request->getPost('description')),
            'quantity' => $this->request->getPost('quantity'),
            'cbm' => $this->request->getPost('cbm'),
            'total_cbm' => $this->request->getPost('total_cbm'),
            'total_usd' => $this->request->getPost('total_usd'),
            'status' => 'PENDING'
        ];

        $cargoId = $this->cargoModel->insert($cargoData);

        if ($cargoId) {
            // Insert pricing rows
            for ($i = 0; $i < count($unitPrices); $i++) {
                if (!empty($unitPrices[$i]) && !empty($amounts[$i])) {
                    $this->pricingModel->insert([
                        'cargo_id' => $cargoId,
                        'unit_price_usd' => $unitPrices[$i],
                        'amount_usd' => $amounts[$i]
                    ]);
                }
            }

            // Update container totals
            $this->updateContainerTotals($cargoData['container_id']);

            // Update customer outstanding balance
            $this->updateCustomerOutstanding($cargoData['customer_id']);

            $this->logActivity('CARGO_ADDED', "Added cargo {$cargoData['cargo_no']} to container");
            return redirect()->to('/containers/view/' . $cargoData['container_id'])->with('success', 'Cargo added successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to add cargo')->withInput();
        }
    }

    public function edit($id)
    {
        $cargo = $this->cargoModel->getWithPricing($id);
        if (!$cargo) {
            return redirect()->to('/cargo')->with('error', 'Cargo item not found');
        }

        $data = [
            'title' => 'Edit Cargo',
            'cargo' => $cargo,
            'container' => $this->containerModel->find($cargo['container_id']),
            'customers' => $this->customerModel->orderBy('customer_name', 'ASC')->findAll()
        ];
        return view('cargo/edit', $data);
    }

    public function update($id)
    {
        $cargo = $this->cargoModel->find($id);
        if (!$cargo) {
            return redirect()->to('/cargo')->with('error', 'Cargo item not found');
        }

        $rules = [
            'customer_id' => 'required',
            'description' => 'required',
            'quantity' => 'required',
            'cbm' => 'required|numeric',
            'total_cbm' => 'required|numeric',
            'total_usd' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $cargoData = [
            'customer_id' => $this->request->getPost('customer_id'),
            'description' => strtoupper($this->request->getPost('description')),
            'quantity' => $this->request->getPost('quantity'),
            'cbm' => $this->request->getPost('cbm'),
            'total_cbm' => $this->request->getPost('total_cbm'),
            'total_usd' => $this->request->getPost('total_usd')
        ];

        $this->cargoModel->update($id, $cargoData);

        // Delete existing pricing and re-insert
        $this->pricingModel->where('cargo_id', $id)->delete();

        $unitPrices = $this->request->getPost('unit_price_usd');
        $amounts = $this->request->getPost('amount_usd');

        if ($unitPrices && $amounts) {
            for ($i = 0; $i < count($unitPrices); $i++) {
                if (!empty($unitPrices[$i]) && !empty($amounts[$i])) {
                    $this->pricingModel->insert([
                        'cargo_id' => $id,
                        'unit_price_usd' => $unitPrices[$i],
                        'amount_usd' => $amounts[$i]
                    ]);
                }
            }
        }

        // Update container totals
        $this->updateContainerTotals($cargo['container_id']);

        // Update customer outstanding balances
        $this->updateCustomerOutstanding($cargo['customer_id']);
        $this->updateCustomerOutstanding($cargoData['customer_id']);

        $this->logActivity('CARGO_UPDATED', "Updated cargo {$cargo['cargo_no']}");
        return redirect()->to('/containers/view/' . $cargo['container_id'])->with('success', 'Cargo updated successfully');
    }

    public function delete($id)
    {
        // Check permission - only admin can delete
        if (!$this->isAdmin()) {
            return redirect()->back()->with('error', 'Access denied. Only admins can delete cargo.');
        }

        $cargo = $this->cargoModel->find($id);
        if (!$cargo) {
            return redirect()->to('/cargo')->with('error', 'Cargo item not found');
        }

        $container_id = $cargo['container_id'];
        $customer_id = $cargo['customer_id'];
        $cargo_no = $cargo['cargo_no'];

        // Delete pricing first
        $this->pricingModel->where('cargo_id', $id)->delete();

        // Delete cargo
        $this->cargoModel->delete($id);

        // Update container totals
        $this->updateContainerTotals($container_id);

        // Update customer outstanding balance
        $this->updateCustomerOutstanding($customer_id);

        $this->logActivity('CARGO_DELETED', "Deleted cargo {$cargo_no}");
        return redirect()->to('/containers/view/' . $container_id)->with('success', 'Cargo deleted successfully');
    }

    public function updateStatus($id)
    {
        $cargo = $this->cargoModel->find($id);
        if (!$cargo) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cargo not found']);
        }

        $newStatus = $this->request->getPost('status');
        $oldStatus = $cargo['status'];

        // Validate status transition
        if (!$this->cargoModel->isValidTransition($oldStatus, $newStatus)) {
            $allowed = $this->cargoModel->getAllowedNextStatuses($oldStatus);
            $allowedList = !empty($allowed) ? implode(', ', $allowed) : 'none';
            return $this->response->setJSON([
                'success' => false,
                'message' => "Cannot change status from '{$oldStatus}' to '{$newStatus}'. Allowed: {$allowedList}"
            ]);
        }

        $this->cargoModel->update($id, ['status' => $newStatus]);
        $this->logActivity('CARGO_STATUS', "Updated cargo {$cargo['cargo_no']} status from {$oldStatus} to {$newStatus}");

        return $this->response->setJSON(['success' => true, 'message' => 'Status updated successfully']);
    }

    public function getCargosJson()
    {
        $cargos = $this->cargoModel->getAllWithPricing();
        return $this->response->setJSON($cargos);
    }

    /**
     * Update container totals (total_cbm and total_amount)
     */
    private function updateContainerTotals($container_id)
    {
        $cargoItems = $this->cargoModel->where('container_id', $container_id)->findAll();

        $total_cbm = array_sum(array_column($cargoItems, 'total_cbm'));
        $total_amount = array_sum(array_column($cargoItems, 'total_usd'));

        $this->containerModel->update($container_id, [
            'total_cbm' => $total_cbm,
            'total_amount' => $total_amount
        ]);
    }

    /**
     * Update customer outstanding balance based on cargo and payments
     */
    private function updateCustomerOutstanding($customer_id)
    {
        // Get all cargo for this customer
        $cargoItems = $this->cargoModel->where('customer_id', $customer_id)->findAll();
        $total_cargo_value = array_sum(array_column($cargoItems, 'total_usd'));

        // Get all payments for this customer
        $paymentModel = new PaymentModel();
        $payments = $paymentModel->where('customer_id', $customer_id)->findAll();
        $total_paid = array_sum(array_column($payments, 'amount_paid'));

        $outstanding = $total_cargo_value - $total_paid;

        $this->customerModel->update($customer_id, ['total_outstanding' => $outstanding]);
    }


    public function getPricing($id)
    {
        $cargo = $this->cargoModel->find($id);
        if (!$cargo) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cargo not found']);
        }

        $pricing = $this->pricingModel->where('cargo_id', $id)->findAll();
        $total = array_sum(array_column($pricing, 'amount_usd'));

        return $this->response->setJSON([
            'success' => true,
            'pricing' => $pricing,
            'total' => $total,
            'cargo_no' => $cargo['cargo_no']
        ]);
    }

    public function getReceipt($id)
    {
        $cargo = $this->cargoModel
            ->select('cargo_items.*, containers.container_no, customers.customer_name')
            ->join('containers', 'containers.id = cargo_items.container_id')
            ->join('customers', 'customers.id = cargo_items.customer_id')
            ->where('cargo_items.id', $id)
            ->first();

        if (!$cargo) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cargo not found']);
        }

        $pricing = $this->pricingModel->where('cargo_id', $id)->findAll();

        return $this->response->setJSON([
            'success' => true,
            'cargo_no' => $cargo['cargo_no'],
            'customer_name' => $cargo['customer_name'],
            'container_no' => $cargo['container_no'],
            'description' => $cargo['description'],
            'quantity' => $cargo['quantity'],
            'cbm' => $cargo['cbm'],
            'total_cbm' => $cargo['total_cbm'],
            'total_usd' => $cargo['total_usd'],
            'status' => $cargo['status'],
            'pricing' => $pricing
        ]);
    }

}