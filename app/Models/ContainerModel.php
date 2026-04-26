<?php

namespace App\Models;

use CodeIgniter\Model;

class ContainerModel extends Model
{
    protected $table = 'containers';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'container_no', 
        'seal_no', 
        'loading_date', 
        'eta', 
        'consignee_name', 
        'tel', 
        'destination', 
        'status', 
        'total_cbm', 
        'total_amount', 
        'created_by'
    ];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Valid status constants
    const STATUS_LOADING = 'LOADING';
    const STATUS_IN_TRANSIT = 'IN TRANSIT';
    const STATUS_ARRIVED = 'ARRIVED';
    const STATUS_DELIVERED = 'DELIVERED';
    const STATUS_DEPARTED = 'DEPARTED';
    
    /**
     * Allowed status transitions
     * Current Status => [Allowed Next Statuses]
     */
    protected $allowedTransitions = [
        self::STATUS_LOADING => [self::STATUS_IN_TRANSIT],
        self::STATUS_IN_TRANSIT => [self::STATUS_ARRIVED, self::STATUS_DEPARTED],
        self::STATUS_ARRIVED => [self::STATUS_DELIVERED],
        self::STATUS_DELIVERED => [], // Final status - no further changes
        self::STATUS_DEPARTED => []   // Final status - no further changes
    ];
    
    /**
     * Check if status transition is valid
     * 
     * @param string $oldStatus Current status
     * @param string $newStatus Desired new status
     * @return bool
     */
    public function isValidTransition($oldStatus, $newStatus)
    {
        // Same status is always allowed (though pointless)
        if ($oldStatus === $newStatus) {
            return true;
        }
        
        // Check if old status has defined transitions
        if (!isset($this->allowedTransitions[$oldStatus])) {
            return false;
        }
        
        // Check if new status is in allowed list
        return in_array($newStatus, $this->allowedTransitions[$oldStatus]);
    }
    
    /**
     * Get allowed next statuses for current status
     * 
     * @param string $currentStatus
     * @return array
     */
    public function getAllowedNextStatuses($currentStatus)
    {
        if (isset($this->allowedTransitions[$currentStatus])) {
            return $this->allowedTransitions[$currentStatus];
        }
        return [];
    }
    
    /**
     * Check if status is a final status (cannot be changed)
     * 
     * @param string $status
     * @return bool
     */
    public function isFinalStatus($status)
    {
        return empty($this->allowedTransitions[$status]);
    }
    
    /**
     * Get status badge class for UI
     * 
     * @param string $status
     * @return string
     */
    public static function getStatusBadgeClass($status)
    {
        return match($status) {
            self::STATUS_LOADING => 'warning',
            self::STATUS_IN_TRANSIT => 'info',
            self::STATUS_ARRIVED => 'success',
            self::STATUS_DELIVERED => 'secondary',
            self::STATUS_DEPARTED => 'primary',
            default => 'secondary',
        };
    }
    
    /**
     * Get status icon for UI
     * 
     * @param string $status
     * @return string
     */
    public static function getStatusIcon($status)
    {
        return match($status) {
            self::STATUS_LOADING => '🚚',
            self::STATUS_IN_TRANSIT => '✈️',
            self::STATUS_ARRIVED => '✅',
            self::STATUS_DELIVERED => '📦',
            self::STATUS_DEPARTED => '🛫',
            default => '📋',
        };
    }
    
    /**
     * Get human readable status label
     * 
     * @param string $status
     * @return string
     */
    public static function getStatusLabel($status)
    {
        return match($status) {
            self::STATUS_LOADING => 'Loading',
            self::STATUS_IN_TRANSIT => 'In Transit',
            self::STATUS_ARRIVED => 'Arrived',
            self::STATUS_DELIVERED => 'Delivered',
            self::STATUS_DEPARTED => 'Departed',
            default => $status,
        };
    }
    
    // Override update method to validate status transition
    public function update($id = null, $data = null): bool
    {
        if ($id === null || $data === null) {
            return false;
        }

        // If id is an array, use parent method (bulk update)
        if (is_array($id)) {
            return parent::update($id, $data);
        }

        // Validate status transition if status is being changed
        if (isset($data['status'])) {
            $currentContainer = $this->find($id);
            if ($currentContainer && !$this->isValidTransition($currentContainer['status'], $data['status'])) {
                log_message('error', "Invalid status transition from {$currentContainer['status']} to {$data['status']}");
                return false;
            }
        }

        // Filter only allowed fields
        $data = array_intersect_key($data, array_flip($this->allowedFields));

        // Add updated_at timestamp
        if ($this->useTimestamps && !isset($data[$this->updatedField])) {
            $data[$this->updatedField] = date('Y-m-d H:i:s');
        }

        // Use raw PDO to avoid CodeIgniter's binding issue on PHP 8.2
        $db = \Config\Database::connect();
        
        // Build the SET clause dynamically
        $setClauses = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            $setClauses[] = "`{$key}` = ?";
            $values[] = $value;
        }
        
        // Add the WHERE clause
        $values[] = $id;
        
        $sql = "UPDATE `{$this->table}` SET " . implode(', ', $setClauses) . " WHERE `{$this->primaryKey}` = ?";
        
        // Execute using PDO directly
        $stmt = $db->query($sql, $values);
        
        return $stmt !== false;
    }
    
    // Override insert method - new containers always start as LOADING
    public function insert($data = null, bool $returnID = true)
    {
        if ($data === null) {
            return false;
        }
        
        // Force status to LOADING for new containers
        if (!isset($data['status'])) {
            $data['status'] = self::STATUS_LOADING;
        }
        
        // Filter allowed fields
        $data = array_intersect_key($data, array_flip($this->allowedFields));
        
        // Add timestamps
        if ($this->useTimestamps) {
            $now = date('Y-m-d H:i:s');
            if (!isset($data[$this->createdField])) {
                $data[$this->createdField] = $now;
            }
            if (!isset($data[$this->updatedField])) {
                $data[$this->updatedField] = $now;
            }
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
    
    /**
     * Get all possible statuses for dropdown
     * 
     * @return array
     */
    public static function getAllStatuses()
    {
        return [
            self::STATUS_LOADING,
            self::STATUS_IN_TRANSIT,
            self::STATUS_ARRIVED,
            self::STATUS_DELIVERED,
            self::STATUS_DEPARTED
        ];
    }
}