<?php

namespace App\Config;

use App\Models\SettingModel;

class EmailConfig
{
    /**
     * Get email configuration from env or database
     * Priority: Environment variables > Database settings
     */
    public static function getConfig()
    {
        $config = [];
        
        // Check if we should use environment variables
        $useEnv = getenv('EMAIL_FROM_ENV') ?: false;
        
        if ($useEnv == 1 || $useEnv === '1' || $useEnv === true) {
            // Load from environment variables
            $config = self::getFromEnv();
        } else {
            // Load from database
            $config = self::getFromDatabase();
        }
        
        return $config;
    }
    
    private static function getFromEnv()
    {
        $smtpEncryption = getenv('SMTP_ENCRYPTION');
        
        $config = [
            'protocol' => 'smtp',
            'SMTPHost' => getenv('SMTP_HOST') ?: 'localhost',
            'SMTPPort' => intval(getenv('SMTP_PORT') ?: 1025),
            'SMTPUser' => getenv('SMTP_USER') ?: '',
            'SMTPPass' => getenv('SMTP_PASS') ?: '',
            'mailType' => 'html',
            'charset' => 'utf-8',
            'newline' => "\r\n",
            'CRLF' => "\r\n",
            'fromName' => getenv('EMAIL_FROM_NAME') ?: 'Shipping Cargo Management',
            'fromEmail' => getenv('EMAIL_FROM_ADDRESS') ?: 'noreply@shippingcargo.com'
        ];
        
        // Only add encryption if it's not 'none'
        if (!empty($smtpEncryption) && $smtpEncryption !== 'none') {
            $config['SMTPCrypto'] = $smtpEncryption;
        }
        
        return $config;
    }
    
    private static function getFromDatabase()
    {
        try {
            $settingModel = new SettingModel();
            
            $smtpEncryption = $settingModel->get('smtp_encryption');
            
            $config = [
                'protocol' => 'smtp',
                'SMTPHost' => $settingModel->get('smtp_host') ?: 'localhost',
                'SMTPPort' => intval($settingModel->get('smtp_port') ?: 1025),
                'SMTPUser' => $settingModel->get('smtp_user') ?: '',
                'SMTPPass' => $settingModel->get('smtp_pass') ?: '',
                'mailType' => 'html',
                'charset' => 'utf-8',
                'newline' => "\r\n",
                'CRLF' => "\r\n",
                'fromName' => $settingModel->get('email_from_name') ?: ($settingModel->get('company_name') ?? 'Shipping Cargo Management'),
                'fromEmail' => $settingModel->get('email_from_address') ?: ($settingModel->get('company_email') ?? 'noreply@shippingcargo.com')
            ];
            
            // Only add encryption if it's not 'none'
            if (!empty($smtpEncryption) && $smtpEncryption !== 'none') {
                $config['SMTPCrypto'] = $smtpEncryption;
            }
            
            return $config;
        } catch (\Exception $e) {
            // If database fails, fall back to env
            return self::getFromEnv();
        }
    }
    
    /**
     * Get email from address
     */
    public static function getFromEmail()
    {
        $useEnv = getenv('EMAIL_FROM_ENV') ?: false;
        
        if ($useEnv == 1 || $useEnv === '1' || $useEnv === true) {
            return getenv('EMAIL_FROM_ADDRESS') ?: 'noreply@shippingcargo.com';
        }
        
        try {
            $settingModel = new SettingModel();
            return $settingModel->get('email_from_address') ?: ($settingModel->get('company_email') ?? 'noreply@shippingcargo.com');
        } catch (\Exception $e) {
            return 'noreply@shippingcargo.com';
        }
    }
    
    /**
     * Get email from name
     */
    public static function getFromName()
    {
        $useEnv = getenv('EMAIL_FROM_ENV') ?: false;
        
        if ($useEnv == 1 || $useEnv === '1' || $useEnv === true) {
            return getenv('EMAIL_FROM_NAME') ?: 'Shipping Cargo Management';
        }
        
        try {
            $settingModel = new SettingModel();
            return $settingModel->get('email_from_name') ?: ($settingModel->get('company_name') ?? 'Shipping Cargo Management');
        } catch (\Exception $e) {
            return 'Shipping Cargo Management';
        }
    }
    
    /**
     * Send email using configured settings
     */
    public static function send($to, $subject, $message, $isHtml = true)
    {
        $config = self::getConfig();
        $fromEmail = $config['fromEmail'];
        $fromName = $config['fromName'];
        
        // Remove from config as they're not part of email library config
        unset($config['fromEmail']);
        unset($config['fromName']);
        
        $email = \Config\Services::email();
        $email->initialize($config);
        
        $email->setFrom($fromEmail, $fromName);
        $email->setTo($to);
        $email->setSubject($subject);
        $email->setMessage($message);
        
        if ($isHtml) {
            $email->setMailType('html');
        }
        
        try {
            return $email->send();
        } catch (\Exception $e) {
            log_message('error', 'Email send failed: ' . $e->getMessage());
            return false;
        }
    }
}