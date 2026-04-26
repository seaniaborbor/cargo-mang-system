<?php

namespace App\Models;

use CodeIgniter\Model;

class CargoItemModel extends Model
{
    protected $table = 'cargo_items';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'cargo_no', 'container_id', 'customer_id', 'description', 
        'quantity', 'uom', 'cbm', 'unit_price', 'amount', 'status'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Status constants
    const STATUS_PENDING = 'PENDING';
    const STATUS_SHIPPED = 'SHIPPED';
    const STATUS_ARRIVED = 'ARRIVED';
    const STATUS_DELIVERED = 'DELIVERED';
    const STATUS_RECEIVED = 'RECEIVED';
    
    /**
     * Allowed status transitions
     * Current Status => [Allowed Next Statuses]
     */
    protected $allowedTransitions = [
        self::STATUS_PENDING => [self::STATUS_SHIPPED],
        self::STATUS_SHIPPED => [self::STATUS_ARRIVED],
        self::STATUS_ARRIVED => [self::STATUS_DELIVERED],
        self::STATUS_DELIVERED => [self::STATUS_RECEIVED],
        self::STATUS_RECEIVED => []  // Final status - no further changes
    ];
    
    /**
     * Check if status transition is valid
     */
    public function isValidTransition($oldStatus, $newStatus)
    {
        if ($oldStatus === $newStatus) {
            return true;
        }
        
        if (!isset($this->allowedTransitions[$oldStatus])) {
            return false;
        }
        
        return in_array($newStatus, $this->allowedTransitions[$oldStatus]);
    }
    
    /**
     * Get allowed next statuses for current status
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
     */
    public function isFinalStatus($status)
    {
        return empty($this->allowedTransitions[$status]);
    }
    
    /**
     * Get status badge class for UI
     */
    public static function getStatusBadgeClass($status)
    {
        return match($status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_SHIPPED => 'info',
            self::STATUS_ARRIVED => 'primary',
            self::STATUS_DELIVERED => 'secondary',
            self::STATUS_RECEIVED => 'success',
            default => 'secondary',
        };
    }
    
    /**
     * Get status icon for UI
     */
    public static function getStatusIcon($status)
    {
        return match($status) {
            self::STATUS_PENDING => '⏳',
            self::STATUS_SHIPPED => '🚢',
            self::STATUS_ARRIVED => '✅',
            self::STATUS_DELIVERED => '📦',
            self::STATUS_RECEIVED => '✔️',
            default => '📋',
        };
    }
    
    /**
     * Get all possible statuses
     */
    public static function getAllStatuses()
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_SHIPPED,
            self::STATUS_ARRIVED,
            self::STATUS_DELIVERED,
            self::STATUS_RECEIVED
        ];
    }
    
    // Override update for PHP 8.2 compatibility with validation
    public function update($id = null, $data = null): bool
    {
        if ($id === null || $data === null) {
            return false;
        }

        if (is_array($id)) {
            return parent::update($id, $data);
        }

        // Validate status transition if status is being changed
        if (isset($data['status'])) {
            $currentCargo = $this->find($id);
            if ($currentCargo && !$this->isValidTransition($currentCargo['status'], $data['status'])) {
                log_message('error', "Invalid cargo status transition from {$currentCargo['status']} to {$data['status']}");
                return false;
            }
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
    
    public function getWithPricing($id)
    {
        $cargo = $this->find($id);
        if ($cargo) {
            $pricingModel = new CargoPricingModel();
            $cargo['pricing'] = $pricingModel->where('cargo_id', $id)->findAll();
        }
        return $cargo;
    }
    
    public function getAllWithPricing()
    {
        $cargos = $this->findAll();
        $pricingModel = new CargoPricingModel();
        
        foreach ($cargos as &$cargo) {
            $cargo['pricing'] = $pricingModel->where('cargo_id', $cargo['id'])->findAll();
        }
        
        return $cargos;
    }
    
    public function getByContainerWithDetails($container_id)
    {
        $cargos = $this
            ->select('cargo_items.*, customers.customer_name, customers.phone')
            ->join('customers', 'customers.id = cargo_items.customer_id')
            ->where('container_id', $container_id)
            ->orderBy('cargo_items.created_at', 'DESC')
            ->findAll();
        
        $pricingModel = new CargoPricingModel();
        
        foreach ($cargos as &$cargo) {
            $cargo['pricing'] = $pricingModel->where('cargo_id', $cargo['id'])->findAll();
        }
        
        return $cargos;
    }
    
    public function isUniqueCargoNoInContainer($cargo_no, $container_id, $exclude_id = null)
    {
        $query = $this->where('container_id', $container_id)
                      ->where('cargo_no', $cargo_no);
        
        if ($exclude_id) {
            $query->where('id !=', $exclude_id);
        }
        
        return $query->countAllResults() === 0;
    }
}