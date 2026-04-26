<?php

namespace App\Controllers;

use App\Models\ContainerModel;
use App\Models\CargoItemModel;
use App\Models\CustomerModel;

class Containers extends BaseController
{
    private $containerModel;
    private $cargoModel;
    private $customerModel;

    public function __construct()
    {
        $this->containerModel = new ContainerModel();
        $this->cargoModel = new CargoItemModel();
        $this->customerModel = new CustomerModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Container Management',
            'containers' => $this->containerModel->orderBy('created_at', 'DESC')->findAll(), 
            'containerModel' => $this->containerModel
        ];
        return view('containers/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add New Container'
        ];
        return view('containers/create', $data);
    }

    public function store()
    {
        $rules = [
            'container_no' => 'required|is_unique[containers.container_no]',
            'loading_date' => 'required|valid_date',
            'eta' => 'required|valid_date',
            'consignee_name' => 'required',
            'destination' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }
        
        $data = [
            'container_no' => strtoupper($this->request->getPost('container_no')),
            'seal_no' => $this->request->getPost('seal_no'),
            'loading_date' => $this->request->getPost('loading_date'),
            'eta' => $this->request->getPost('eta'),
            'consignee_name' => $this->request->getPost('consignee_name'),
            'tel' => $this->request->getPost('tel'),
            'destination' => $this->request->getPost('destination'),
            'status' => ContainerModel::STATUS_LOADING // Using constant
        ];
        
        if (session()->get('user_id')) {
            $data['created_by'] = session()->get('user_id');
        }
        
        if ($this->containerModel->insert($data)) {
            $this->logActivity('CONTAINER_CREATED', "Created container: {$data['container_no']}");
            return redirect()->to('/containers')->with('success', 'Container created successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to create container')->withInput();
        }
    }

    public function view($id)
    {
        $container = $this->containerModel->find($id);
        if (!$container) {
            return redirect()->to('/containers')->with('error', 'Container not found');
        }
        
        $db = \Config\Database::connect();
        
        // Get cargo items with pricing
        $cargoItems = $this->cargoModel
            ->select('cargo_items.*, customers.customer_name, customers.phone, customers.id as customer_id')
            ->join('customers', 'customers.id = cargo_items.customer_id')
            ->where('container_id', $id)
            ->orderBy('cargo_items.created_at', 'DESC')
            ->findAll();
        
        // Load pricing and calculate payment info for each cargo item
        $pricingModel = new \App\Models\CargoPricingModel();
        foreach ($cargoItems as &$item) {
            $item['pricing'] = $pricingModel->where('cargo_id', $item['id'])->findAll();
            
            // Get total payments for this cargo
            $paymentSql = "SELECT COALESCE(SUM(amount_paid), 0) as total_paid FROM payments WHERE cargo_id = ?";
            $query = $db->query($paymentSql, [$item['id']]);
            $totalPaid = $query->getRow()->total_paid ?? 0;
            
            $item['total_paid'] = $totalPaid;
            $item['balance'] = $item['total_usd'] - $totalPaid;
        }
        
        // Pass container model to view for status helper methods
        $data = [
            'title' => 'Container Details',
            'container' => $container,
            'cargo_items' => $cargoItems,
            'total_cargo_cbm' => array_sum(array_column($cargoItems, 'total_cbm')),
            'total_cargo_amount' => array_sum(array_column($cargoItems, 'total_usd')),
            'containerModel' => $this->containerModel
        ];
        
        return view('containers/view', $data);
    }

    public function edit($id)
    {
        $container = $this->containerModel->find($id);
        if (!$container) {
            return redirect()->to('/containers')->with('error', 'Container not found');
        }

        $data = [
            'title' => 'Edit Container',
            'container' => $container,
            'containerModel' => $this->containerModel
        ];
        return view('containers/edit', $data);
    }

    public function update($id)
    {
        $container = $this->containerModel->find($id);
        if (!$container) {
            return redirect()->to('/containers')->with('error', 'Container not found');
        }

        $rules = [
            'container_no' => "required|is_unique[containers.container_no,id,{$id}]",
            'loading_date' => 'required|valid_date',
            'eta' => 'required|valid_date',
            'consignee_name' => 'required',
            'destination' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $newStatus = $this->request->getPost('status');
        
        // Validate status transition if status is being changed
        if ($newStatus && $newStatus != $container['status']) {
            if (!$this->containerModel->isValidTransition($container['status'], $newStatus)) {
                $allowed = $this->containerModel->getAllowedNextStatuses($container['status']);
                $allowedList = !empty($allowed) ? implode(', ', $allowed) : 'none';
                return redirect()->back()->with('error', "Invalid status transition. Cannot change from '{$container['status']}' to '{$newStatus}'. Allowed: {$allowedList}")->withInput();
            }
        }

        $data = [
            'container_no' => strtoupper($this->request->getPost('container_no')),
            'seal_no' => $this->request->getPost('seal_no'),
            'loading_date' => $this->request->getPost('loading_date'),
            'eta' => $this->request->getPost('eta'),
            'consignee_name' => $this->request->getPost('consignee_name'),
            'tel' => $this->request->getPost('tel'),
            'destination' => $this->request->getPost('destination')
        ];
        
        // Only update status if provided and valid
        if ($newStatus) {
            $data['status'] = $newStatus;
        }

        // Now use the model's update method
        if ($this->containerModel->update($id, $data)) {
            $this->logActivity('CONTAINER_UPDATED', "Updated container: {$data['container_no']}");
            return redirect()->to('/containers')->with('success', 'Container updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to update container')->withInput();
        }
    }
    
    public function updateStatus($id)
    {
        $container = $this->containerModel->find($id);
        if (!$container) {
            return $this->response->setJSON(['success' => false, 'message' => 'Container not found']);
        }

        $newStatus = $this->request->getPost('status');
        $oldStatus = $container['status'];
        
        // Validate status transition
        if (!$this->containerModel->isValidTransition($oldStatus, $newStatus)) {
            $allowed = $this->containerModel->getAllowedNextStatuses($oldStatus);
            $allowedList = !empty($allowed) ? implode(', ', $allowed) : 'none';
            return $this->response->setJSON([
                'success' => false, 
                'message' => "Cannot change status from '{$oldStatus}' to '{$newStatus}'. Allowed: {$allowedList}"
            ]);
        }

        // Update container status
        $this->containerModel->update($id, ['status' => $newStatus]);

        // Automation: Update all cargo items status when container arrives or delivered
        if ($newStatus == ContainerModel::STATUS_ARRIVED) {
            $this->cargoModel->where('container_id', $id)->set(['status' => 'ARRIVED'])->update();
        } elseif ($newStatus == ContainerModel::STATUS_DELIVERED) {
            $this->cargoModel->where('container_id', $id)->set(['status' => 'DELIVERED'])->update();
        }

        $this->logActivity('STATUS_CHANGE', "Container {$container['container_no']}: {$oldStatus} → {$newStatus}");

        return $this->response->setJSON(['success' => true, 'message' => 'Status updated successfully']);
    }

    public function delete($id)
    {
        // Check permission - only admin can delete
        if (!$this->isAdmin()) {
            return redirect()->back()->with('error', 'Access denied. Only admins can delete containers.');
        }

        $container = $this->containerModel->find($id);
        if (!$container) {
            return redirect()->to('/containers')->with('error', 'Container not found');
        }

        // Check if container has cargo items
        $cargoCount = $this->cargoModel->where('container_id', $id)->countAllResults();
        if ($cargoCount > 0) {
            return redirect()->back()->with('error', "Cannot delete container with {$cargoCount} cargo items. Delete the cargo items first.");
        }

        $this->containerModel->delete($id);
        $this->logActivity('CONTAINER_DELETED', "Deleted container: {$container['container_no']}");

        return redirect()->to('/containers')->with('success', 'Container deleted successfully');
    }

    public function getContainersJson()
    {
        $containers = $this->containerModel->orderBy('created_at', 'DESC')->findAll();
        return $this->response->setJSON($containers);
    }

    public function printView($id)
    {
        $container = $this->containerModel->find($id);
        if (!$container) {
            return redirect()->to('/containers')->with('error', 'Container not found');
        }

        // Get cargo items with pricing and customer details
        $cargoItems = $this->cargoModel
            ->select('cargo_items.*, customers.customer_name, customers.phone, customers.id as customer_id')
            ->join('customers', 'customers.id = cargo_items.customer_id')
            ->where('container_id', $id)
            ->orderBy('cargo_items.created_at', 'DESC')
            ->findAll();

        // Load pricing for each cargo item
        $pricingModel = new \App\Models\CargoPricingModel();
        foreach ($cargoItems as &$item) {
            $item['pricing'] = $pricingModel->where('cargo_id', $item['id'])->findAll();
        }

        // Get company settings for print
        $companySettings = getAllCompanySettings();

        $data = [
            'title' => 'Container Details - ' . $container['container_no'],
            'container' => $container,
            'cargo_items' => $cargoItems,
            'total_cargo_cbm' => array_sum(array_column($cargoItems, 'total_cbm')),
            'total_cargo_amount' => array_sum(array_column($cargoItems, 'total_usd')),
            'company' => $companySettings
        ];

        return view('containers/print', $data);
    }
}