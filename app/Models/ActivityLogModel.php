<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 'action', 'details', 'ip_address', 'user_agent'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;
    
    // Override insert to use raw PDO for PHP 8.2 compatibility
    public function insert($data = null, bool $returnID = true)
    {
        if ($data === null) {
            return false;
        }
        
        // Filter allowed fields
        $data = array_intersect_key($data, array_flip($this->allowedFields));
        
        // Add created_at timestamp
        if ($this->useTimestamps && !isset($data[$this->createdField])) {
            $data[$this->createdField] = date('Y-m-d H:i:s');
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
}