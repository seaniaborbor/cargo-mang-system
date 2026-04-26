<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;

class ActivityLog extends BaseController
{
    private $activityModel;
    
    public function __construct()
    {
        $this->activityModel = new ActivityLogModel();
    }
    
    public function index()
    {
        // Only admin can access activity logs
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Admin only.');
        }
        
        $db = \Config\Database::connect();
        
        // Get filter parameters
        $action = $this->request->getGet('action');
        $userId = $this->request->getGet('user_id');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        
        // Build query
        $whereConditions = [];
        $params = [];
        
        if ($action && $action != 'all') {
            $whereConditions[] = "action = ?";
            $params[] = $action;
        }
        if ($userId && $userId != 'all') {
            $whereConditions[] = "user_id = ?";
            $params[] = $userId;
        }
        if ($dateFrom && $dateFrom != '') {
            $whereConditions[] = "DATE(created_at) >= ?";
            $params[] = $dateFrom;
        }
        if ($dateTo && $dateTo != '') {
            $whereConditions[] = "DATE(created_at) <= ?";
            $params[] = $dateTo;
        }
        
        $whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";
        
        $sql = "SELECT 
                    activity_logs.*,
                    users.username,
                    users.email
                FROM activity_logs
                LEFT JOIN users ON users.id = activity_logs.user_id
                $whereClause
                ORDER BY activity_logs.created_at DESC
                LIMIT 500";
        
        $query = $db->query($sql, $params);
        $activities = $query->getResultArray();
        
        // Get users for filter dropdown
        $userSql = "SELECT id, username FROM users ORDER BY username ASC";
        $userQuery = $db->query($userSql);
        $users = $userQuery->getResultArray();
        
        // Get action types for filter
        $actionSql = "SELECT DISTINCT action FROM activity_logs ORDER BY action ASC";
        $actionQuery = $db->query($actionSql);
        $actions = $actionQuery->getResultArray();
        
        // Statistics
        $totalSql = "SELECT COUNT(*) as count FROM activity_logs";
        $totalQuery = $db->query($totalSql);
        $totalActivities = $totalQuery->getRow()->count ?? 0;
        
        $todaySql = "SELECT COUNT(*) as count FROM activity_logs WHERE DATE(created_at) = CURDATE()";
        $todayQuery = $db->query($todaySql);
        $todayActivities = $todayQuery->getRow()->count ?? 0;
        
        $uniqueUsersSql = "SELECT COUNT(DISTINCT user_id) as count FROM activity_logs";
        $uniqueQuery = $db->query($uniqueUsersSql);
        $uniqueUsers = $uniqueQuery->getRow()->count ?? 0;
        
        $data = [
            'title' => 'Activity Log',
            'activities' => $activities,
            'users' => $users,
            'actions' => $actions,
            'totalActivities' => $totalActivities,
            'todayActivities' => $todayActivities,
            'uniqueUsers' => $uniqueUsers,
            'selectedAction' => $action,
            'selectedUserId' => $userId,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo
        ];
        
        return view('activity/index', $data);
    }
    
    public function clear()
    {
        // Only admin can access activity logs
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Admin only.');
        }
        
        $days = $this->request->getPost('days') ?? 30;
        $this->activityModel->cleanupOldLogs($days);
        
        $this->logActivity('ACTIVITY_LOG_CLEARED', "Cleared activity logs older than {$days} days");
        
        return redirect()->to('/activity')->with('success', "Activity logs older than {$days} days have been cleared.");
    }
}