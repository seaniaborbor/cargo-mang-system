<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    private $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
    }
    
    public function index()
    {
        // Check if admin
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Admin only.');
        }
        
        $data = [
            'title' => 'User Management',
            'users' => $this->userModel->getAllUsers()
        ];
        return view('users/index', $data);
    }
    
    public function create()
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $data = ['title' => 'Add New User'];
        return view('users/create', $data);
    }
    
    public function store()
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $rules = [
            'username' => 'required|min_length[3]|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'matches[password]',
            'role' => 'required|in_list[admin,staff,viewer]',
            'status' => 'required|in_list[active,inactive]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }
        
        $this->userModel->insert([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role' => $this->request->getPost('role'),
            'status' => $this->request->getPost('status')
        ]);
        
        $this->logActivity('USER_CREATED', "Created user: " . $this->request->getPost('username'));
        
        return redirect()->to('/users')->with('success', 'User created successfully');
    }
    
    public function edit($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }
        
        $data = [
            'title' => 'Edit User',
            'user' => $user
        ];
        return view('users/edit', $data);
    }
    
    public function update($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }
        
        $rules = [
            'username' => "required|min_length[3]|is_unique[users.username,id,{$id}]",
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role' => 'required|in_list[admin,staff,viewer]',
            'status' => 'required|in_list[active,inactive]'
        ];
        
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
            $rules['confirm_password'] = 'matches[password]';
        }
        
        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }
        
        $updateData = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'status' => $this->request->getPost('status')
        ];
        
        if ($this->request->getPost('password')) {
            $updateData['password'] = $this->request->getPost('password');
        }
        
        $this->userModel->update($id, $updateData);
        
        $this->logActivity('USER_UPDATED', "Updated user ID: {$id}");
        
        return redirect()->to('/users')->with('success', 'User updated successfully');
    }
    
    public function delete($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        // Prevent admin from deleting themselves
        if ($id == $this->session->get('user_id')) {
            return redirect()->back()->with('error', 'You cannot delete your own account');
        }
        
        $user = $this->userModel->find($id);
        if ($user) {
            $this->userModel->delete($id);
            $this->logActivity('USER_DELETED', "Deleted user: {$user['username']}");
            return redirect()->to('/users')->with('success', 'User deleted successfully');
        }
        
        return redirect()->to('/users')->with('error', 'User not found');
    }
}