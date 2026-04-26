<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'customer_id', 'container_id', 'cargo_id', 'amount_paid', 
        'payment_date', 'payment_method', 'reference_no', 'notes', 'received_by'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;
    
    // Override insert for PHP 8.2 compatibility - Using raw PDO
    public function insert($data = null, bool $returnID = true)
    {
        if ($data === null) {
            return false;
        }
        
        // Filter allowed fields
        $data = array_intersect_key($data, array_flip($this->allowedFields));
        
        // Add created_at timestamp manually
        $now = date('Y-m-d H:i:s');
        if ($this->useTimestamps && !isset($data[$this->createdField])) {
            $data[$this->createdField] = $now;
        }
        
        // Use raw PDO for insert
        $db = \Config\Database::connect();
        
        $fields = array_keys($data);
        $placeholders = array_fill(0, count($fields), '?');
        $values = array_values($data);
        
        $sql = "INSERT INTO `{$this->table}` (`" . implode('`, `', $fields) . "`) VALUES (" . implode(', ', $placeholders) . ")";
        
        $stmt = $db->query($sql, $values);
        
        if ($returnID && $stmt !== false) {
            return $db->insertID();
        }
        
        return $stmt !== false;
    }
    
    // Override update for PHP 8.2 compatibility - Using raw PDO
    public function update($id = null, $data = null): bool
    {
        if ($id === null || $data === null) {
            return false;
        }

        // Filter allowed fields only
        $data = array_intersect_key($data, array_flip($this->allowedFields));
        
        if (empty($data)) {
            return false;
        }

        $db = \Config\Database::connect();
        
        // Build SET clause manually
        $setParts = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            $setParts[] = "`{$key}` = ?";
            $values[] = $value;
        }
        
        // Add the ID at the end for WHERE clause
        $values[] = $id;
        
        $sql = "UPDATE `{$this->table}` SET " . implode(', ', $setParts) . " WHERE `{$this->primaryKey}` = ?";
        
        $stmt = $db->query($sql, $values);
        
        return $stmt !== false;
    }
    
    // Get payments with all details using raw query
    public function getPaymentsWithDetails()
    {
        $db = \Config\Database::connect();
        
        $sql = "SELECT 
                    payments.*, 
                    customers.customer_name, 
                    customers.phone, 
                    containers.container_no, 
                    cargo_items.cargo_no, 
                    cargo_items.description as cargo_description
                FROM payments
                LEFT JOIN customers ON customers.id = payments.customer_id
                LEFT JOIN containers ON containers.id = payments.container_id
                LEFT JOIN cargo_items ON cargo_items.id = payments.cargo_id
                ORDER BY payments.payment_date DESC";
        
        $query = $db->query($sql);
        return $query->getResultArray();
    }
    
    // Get payments by customer
    public function getPaymentsByCustomer($customer_id)
    {
        $db = \Config\Database::connect();
        
        $sql = "SELECT 
                    payments.*, 
                    containers.container_no, 
                    cargo_items.cargo_no
                FROM payments
                LEFT JOIN containers ON containers.id = payments.container_id
                LEFT JOIN cargo_items ON cargo_items.id = payments.cargo_id
                WHERE payments.customer_id = ?
                ORDER BY payments.payment_date DESC";
        
        $query = $db->query($sql, [$customer_id]);
        return $query->getResultArray();
    }
    
    // Get payments by cargo
    public function getPaymentsByCargo($cargo_id)
    {
        $db = \Config\Database::connect();
        
        $sql = "SELECT * FROM payments WHERE cargo_id = ? ORDER BY payment_date DESC";
        $query = $db->query($sql, [$cargo_id]);
        return $query->getResultArray();
    }
}