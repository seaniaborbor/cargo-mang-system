<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'customer_name', 'phone', 'email', 'address', 'total_outstanding'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Override update for PHP 8.2 compatibility
    public function update($id = null, $data = null): bool
    {
        if ($id === null || $data === null) {
            return false;
        }

        if (is_array($id)) {
            return parent::update($id, $data);
        }

        $data = array_intersect_key($data, array_flip($this->allowedFields));

        if ($this->useTimestamps && !isset($data[$this->updatedField])) {
            $data[$this->updatedField] = date('Y-m-d H:i:s');
        }

        $db = \Config\Database::connect();
        
        $setClauses = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            $setClauses[] = "`{$key}` = ?";
            $values[] = $value;
        }
        
        $values[] = $id;
        
        $sql = "UPDATE `{$this->table}` SET " . implode(', ', $setClauses) . " WHERE `{$this->primaryKey}` = ?";
        $stmt = $db->query($sql, $values);
        
        return $stmt !== false;
    }
}