<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\CargoItemModel;
use App\Models\PaymentModel;
use App\Models\ContainerModel;
use App\Models\CargoPricingModel; // Add this

class Customers extends BaseController
{
    private $customerModel;
    private $cargoModel;
    private $paymentModel;
    private $containerModel;
    private $pricingModel; // Add this
    
    public function __construct()
    {
        $this->customerModel = new CustomerModel();
        $this->cargoModel = new CargoItemModel();
        $this->paymentModel = new PaymentModel();
        $this->containerModel = new ContainerModel();
        $this->pricingModel = new CargoPricingModel(); // Add this
    }
    
    public function index()
    {
        $data = [
            'title' => 'Customer Management',
            'customers' => $this->customerModel->orderBy('created_at', 'DESC')->findAll()
        ];
        return view('customers/index', $data);
    }
    
    public function create()
    {
        $data = ['title' => 'Add New Customer'];
        return view('customers/create', $data);
    }
    
    public function store()
    {
        $rules = [
            'customer_name' => 'required|min_length[3]',
            'phone' => 'permit_empty|min_length[6]',
            'email' => 'permit_empty|valid_email|is_unique[customers.email]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }
        
        $data = [
            'customer_name' => $this->request->getPost('customer_name'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'address' => $this->request->getPost('address')
        ];
        
        if ($this->customerModel->insert($data)) {
            $this->logActivity('CUSTOMER_CREATED', "Created customer: {$data['customer_name']}");
            return redirect()->to('/customers')->with('success', 'Customer created successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to create customer')->withInput();
        }
    }
    
    public function view($id)
    {
        $customer = $this->customerModel->find($id);
        if (!$customer) {
            return redirect()->to('/customers')->with('error', 'Customer not found');
        }
        
        // Get cargo items for this customer with container info
        $cargoItems = $this->cargoModel
            ->select('cargo_items.*, containers.container_no')
            ->join('containers', 'containers.id = cargo_items.container_id')
            ->where('cargo_items.customer_id', $id)
            ->orderBy('cargo_items.created_at', 'DESC')
            ->findAll();
        
        // Load pricing for each cargo item and add customer name
        foreach ($cargoItems as &$item) {
            $item['pricing'] = $this->pricingModel->where('cargo_id', $item['id'])->findAll();
            $item['customer_name'] = $customer['customer_name'];
        }
        
        // Get payment history
        $payments = $this->paymentModel
            ->where('customer_id', $id)
            ->orderBy('payment_date', 'DESC')
            ->findAll();
        
        // Calculate totals
        $total_cargo_value = array_sum(array_column($cargoItems, 'total_usd'));
        $total_paid = array_sum(array_column($payments, 'amount_paid'));
        $outstanding = $total_cargo_value - $total_paid;
        
        $data = [
            'title' => 'Customer Details',
            'customer' => $customer,
            'cargo_items' => $cargoItems,
            'payments' => $payments,
            'total_cargo_value' => $total_cargo_value,
            'total_paid' => $total_paid,
            'outstanding' => $outstanding
        ];
        
        return view('customers/view', $data);
    }
    
    public function edit($id)
    {
        $customer = $this->customerModel->find($id);
        if (!$customer) {
            return redirect()->to('/customers')->with('error', 'Customer not found');
        }
        
        $data = [
            'title' => 'Edit Customer',
            'customer' => $customer
        ];
        return view('customers/edit', $data);
    }
    
    public function update($id)
    {
        $customer = $this->customerModel->find($id);
        if (!$customer) {
            return redirect()->to('/customers')->with('error', 'Customer not found');
        }
        
        $rules = [
            'customer_name' => 'required|min_length[3]',
            'phone' => 'permit_empty|min_length[6]',
            'email' => "permit_empty|valid_email|is_unique[customers.email,id,{$id}]"
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }
        
        $data = [
            'customer_name' => $this->request->getPost('customer_name'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'address' => $this->request->getPost('address')
        ];
        
        if ($this->customerModel->update($id, $data)) {
            $this->logActivity('CUSTOMER_UPDATED', "Updated customer: {$data['customer_name']}");
            return redirect()->to('/customers')->with('success', 'Customer updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to update customer')->withInput();
        }
    }
    
    public function delete($id)
    {
        // Check permission - only admin can delete
        if (!$this->isAdmin()) {
            return redirect()->back()->with('error', 'Access denied. Only admins can delete customers.');
        }
        
        $customer = $this->customerModel->find($id);
        if (!$customer) {
            return redirect()->to('/customers')->with('error', 'Customer not found');
        }
        
        // Check if customer has cargo items
        $cargoCount = $this->cargoModel->where('customer_id', $id)->countAllResults();
        if ($cargoCount > 0) {
            return redirect()->back()->with('error', "Cannot delete customer with {$cargoCount} cargo items. Delete the cargo items first.");
        }
        
        $this->customerModel->delete($id);
        $this->logActivity('CUSTOMER_DELETED', "Deleted customer: {$customer['customer_name']}");
        
        return redirect()->to('/customers')->with('success', 'Customer deleted successfully');
    }
    
    public function getCustomersJson()
    {
        $customers = $this->customerModel->orderBy('customer_name', 'ASC')->findAll();
        return $this->response->setJSON($customers);
    }
}