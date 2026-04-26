<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username', 
        'email', 
        'password', 
        'role', 
        'status',
        'last_login',
        'reset_token',
        'profile_picture',
        'reset_expires'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];
    
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
    
    public function getAllUsers()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }
    
    public function getActiveUsers()
    {
        return $this->where('status', 'active')->findAll();
    }
    
    public function countByRole($role)
    {
        return $this->where('role', $role)->countAllResults();
    }
    
    public function updateLastLogin($userId)
    {
        $db = \Config\Database::connect();
        return $db->query("UPDATE users SET last_login = NOW() WHERE id = ?", [$userId]);
    }
    
    public function generateResetToken($email)
    {
        $user = $this->where('email', $email)->first();
        if (!$user) {
            return false;
        }
        
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        $this->update($user['id'], [
            'reset_token' => $token,
            'reset_expires' => $expires
        ]);
        
        return [
            'token' => $token,
            'email' => $user['email'],
            'username' => $user['username']
        ];
    }
    
    public function verifyResetToken($token)
    {
        $user = $this->where('reset_token', $token)
                     ->where('reset_expires >', date('Y-m-d H:i:s'))
                     ->first();
        
        return $user;
    }
    
    public function resetPassword($token, $newPassword)
    {
        $user = $this->where('reset_token', $token)->first();
        if (!$user) {
            return false;
        }
        
        $this->update($user['id'], [
            'password' => $newPassword,
            'reset_token' => null,
            'reset_expires' => null
        ]);
        
        return true;
    }
}