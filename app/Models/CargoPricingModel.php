<?php

namespace App\Models;

use CodeIgniter\Model;

class CargoPricingModel extends Model
{
    protected $table = 'cargo_pricing';
    protected $primaryKey = 'id';
    protected $allowedFields = ['cargo_id', 'unit_price_usd', 'amount_usd'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;
    
    // Override insert for PHP 8.2 compatibility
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
    
    public function getTotalAmountForCargo($cargo_id)
    {
        return $this->where('cargo_id', $cargo_id)
                    ->selectSum('amount_usd')
                    ->get()
                    ->getRow()
                    ->amount_usd ?? 0;
    }
    
    public function getPricingSummary($cargo_id)
    {
        return $this->where('cargo_id', $cargo_id)->findAll();
    }
}