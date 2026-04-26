<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['url', 'form', 'session', 'settings', 'email'];
    protected $session;
    protected $db;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
        
        // Check if user is logged in for all controllers except Auth
        $currentSegment = service('uri')->getSegment(1);
        
        if (!in_array($currentSegment, ['auth', ''])) {
            if (!$this->session->get('isLoggedIn')) {
                $this->session->setFlashdata('error', 'Please login to access this page');
                header('Location: ' . base_url('auth/login'));
                exit();
            }
        }
    }
    
    protected function hasPermission($requiredRole)
    {
        $userRole = $this->session->get('role');
        
        if ($userRole == 'admin') {
            return true;
        }
        
        if ($userRole == $requiredRole) {
            return true;
        }
        
        return false;
    }
    
    protected function isAdmin()
    {
        return $this->session->get('role') == 'admin';
    }
    
    protected function logActivity($action, $details = null)
    {
        try {
            $db = \Config\Database::connect();
            
            $sql = "INSERT INTO activity_logs (user_id, action, details, ip_address, user_agent, created_at) 
                    VALUES (?, ?, ?, ?, ?, NOW())";
            
            $db->query($sql, [
                $this->session->get('user_id'),
                $action,
                $details,
                $this->request->getIPAddress(),
                $this->request->getUserAgent()->getAgentString()
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Failed to log activity: ' . $e->getMessage());
        }
    }
}