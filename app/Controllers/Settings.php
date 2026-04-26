<?php

namespace App\Controllers;

use App\Models\SettingModel;

class Settings extends BaseController
{
    private $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    public function index()
    {
        // Only admin can access settings
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Admin only.');
        }

        $data = [
            'title' => 'System Settings',
            'settings' => $this->getAllSettings()
        ];

        return view('settings/index', $data);
    }

    public function update()
    {
        // Only admin can access settings
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Admin only.');
        }

        // Save all settings
        $this->saveCompanySettings();
        $this->saveCurrencySettings();
        $this->saveEmailSettings();
        $this->savePerformanceSettings();
        $this->saveApiSettings(); // Add this line

        $this->logActivity('SETTINGS_UPDATED', 'System settings were updated');

        return redirect()->to('/settings')->with('success', 'All settings saved successfully');
    }

    private function saveCompanySettings()
    {
        $settings = [
            'company_name' => $this->request->getPost('company_name'),
            'company_logo' => $this->request->getPost('company_logo'),
            'company_address' => $this->request->getPost('company_address'),
            'company_phone' => $this->request->getPost('company_phone'),
            'company_email' => $this->request->getPost('company_email'),
            'company_website' => $this->request->getPost('company_website'),
            'company_tax_id' => $this->request->getPost('company_tax_id'),
            'invoice_footer' => $this->request->getPost('invoice_footer')
        ];

        foreach ($settings as $key => $value) {
            if ($value !== null) {
                $this->settingModel->saveSetting($key, $value);
            }
        }
    }

    private function saveCurrencySettings()
    {
        $settings = [
            'currency' => $this->request->getPost('currency'),
            'currency_symbol' => $this->request->getPost('currency_symbol'),
            'currency_position' => $this->request->getPost('currency_position'),
            'cbm_rate' => $this->request->getPost('cbm_rate'),
            'date_format' => $this->request->getPost('date_format'),
            'timezone' => $this->request->getPost('timezone'),
            'decimal_places' => $this->request->getPost('decimal_places'),
            'thousand_separator' => $this->request->getPost('thousand_separator')
        ];

        foreach ($settings as $key => $value) {
            if ($value !== null) {
                $this->settingModel->saveSetting($key, $value);
            }
        }
    }

    private function saveEmailSettings()
    {
        $settings = [
            'smtp_host' => $this->request->getPost('smtp_host'),
            'smtp_port' => $this->request->getPost('smtp_port'),
            'smtp_user' => $this->request->getPost('smtp_user'),
            'smtp_pass' => $this->request->getPost('smtp_pass'),
            'smtp_encryption' => $this->request->getPost('smtp_encryption'),
            'email_from_name' => $this->request->getPost('email_from_name'),
            'email_from_address' => $this->request->getPost('email_from_address')
        ];

        foreach ($settings as $key => $value) {
            if ($value !== null) {
                $this->settingModel->saveSetting($key, $value);
            }
        }
    }

    private function savePerformanceSettings()
    {
        $settings = [
            'backup_auto' => $this->request->getPost('backup_auto'),
            'backup_frequency' => $this->request->getPost('backup_frequency'),
            'backup_time' => $this->request->getPost('backup_time'),
            'log_retention_days' => $this->request->getPost('log_retention_days'),
            'session_timeout' => $this->request->getPost('session_timeout'),
            'items_per_page' => $this->request->getPost('items_per_page'),
            'cache_enabled' => $this->request->getPost('cache_enabled'),
            'debug_mode' => $this->request->getPost('debug_mode')
        ];

        foreach ($settings as $key => $value) {
            if ($value !== null) {
                $this->settingModel->saveSetting($key, $value);
            }
        }
    }

    public function backup()
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Admin only.');
        }

        $db = \Config\Database::connect();

        $tables = $db->listTables();

        $backup = "-- " . ($this->getSetting('company_name', 'Shipping Cargo Management System')) . " Backup\n";
        $backup .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        $backup .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            if (strpos($table, 'migration') !== false) {
                continue;
            }

            $query = $db->query("SHOW CREATE TABLE `$table`");
            $row = $query->getRow();
            if ($row && isset($row->{'Create Table'})) {
                $backup .= "\n" . $row->{'Create Table'} . ";\n\n";
            }

            $query = $db->query("SELECT * FROM `$table`");
            $rows = $query->getResultArray();

            foreach ($rows as $row) {
                $columns = array_keys($row);
                $values = array_map(function ($val) {
                    if ($val === null)
                        return 'NULL';
                    return "'" . addslashes($val) . "'";
                }, array_values($row));

                $backup .= "INSERT INTO `$table` (`" . implode("`, `", $columns) . "`) VALUES (" . implode(", ", $values) . ");\n";
            }
            $backup .= "\n";
        }

        $backup .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';

        return $this->response->download($filename, $backup);
    }

   private function getAllSettings()
{
    $dbSettings = $this->settingModel->findAll();
    $settingsArray = [];
    
    foreach ($dbSettings as $setting) {
        $settingsArray[$setting['setting_key']] = $setting['setting_value'];
    }
    
    $defaults = [
        // Company Information
        'company_name' => 'Shipping Cargo Management System',
        'company_logo' => '',
        'company_address' => '',
        'company_phone' => '',
        'company_email' => '',
        'company_website' => '',
        'company_tax_id' => '',
        'company_tagline' => 'Container & Cargo Management System',
        'invoice_footer' => 'Thank you for your business!',
        
        // Currency & Rate
        'currency' => 'USD',
        'currency_symbol' => '$',
        'currency_position' => 'before',
        'cbm_rate' => '270',
        'date_format' => 'd M Y',
        'timezone' => 'UTC',
        'decimal_places' => '2',
        'thousand_separator' => ',',
        
        // Email Settings
        'smtp_host' => '',
        'smtp_port' => '587',
        'smtp_user' => '',
        'smtp_pass' => '',
        'smtp_encryption' => 'tls',
        'email_from_name' => '',
        'email_from_address' => '',
        
        // Performance Settings
        'backup_auto' => '1',
        'backup_frequency' => 'daily',
        'backup_time' => '00:00',
        'log_retention_days' => '30',
        'session_timeout' => '3600',
        'items_per_page' => '10',
        'cache_enabled' => '1',
        'debug_mode' => '0',
        
        // API Settings
        'openrouter_api_key' => '',
        'openrouter_model' => 'deepseek/deepseek-chat',
        'ai_chat_enabled' => '1',
        'ai_system_prompt' => 'You are a helpful assistant for a Shipping Container and Cargo Management System. Help users with questions about containers, cargo, payments, customers, and reports. Keep answers concise and helpful.'
    ];
    
    $settings = [];
    foreach ($defaults as $key => $default) {
        $settings[$key] = $settingsArray[$key] ?? $default;
    }
    
    return $settings;
}

public function testApi()
{
    if (!$this->isAdmin()) {
        return $this->response->setJSON(['success' => false, 'message' => 'Access denied']);
    }
    
    $apiKey = $this->request->getPost('api_key');
    $model = $this->request->getPost('model');
    
    if (empty($apiKey)) {
        return $this->response->setJSON(['success' => false, 'message' => 'API key is required']);
    }
    
    $ch = curl_init('https://openrouter.ai/api/v1/chat/completions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'model' => $model,
        'messages' => [
            ['role' => 'user', 'content' => 'Say "API works!" in 3 words']
        ],
        'max_tokens' => 50
    ]));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        return $this->response->setJSON(['success' => true, 'message' => 'API key is valid!']);
    } else {
        return $this->response->setJSON(['success' => false, 'message' => 'Invalid API key or connection failed']);
    }
}

    private function saveApiSettings()
    {
        $settings = [
            'openrouter_api_key' => $this->request->getPost('openrouter_api_key'),
            'openrouter_model' => $this->request->getPost('openrouter_model'),
            'ai_chat_enabled' => $this->request->getPost('ai_chat_enabled') ?? '0',
            'ai_system_prompt' => $this->request->getPost('ai_system_prompt')
        ];

        foreach ($settings as $key => $value) {
            if ($value !== null) {
                $this->settingModel->saveSetting($key, $value);
            }
        }
    }

    private function getSetting($key, $default = null)
    {
        $value = $this->settingModel->get($key);
        return $value !== null ? $value : $default;
    }
}