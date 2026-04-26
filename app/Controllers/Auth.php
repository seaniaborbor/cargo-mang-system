<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        // Get company settings for login page
        $settingModel = new \App\Models\SettingModel();
        $companySettings = [
            'company_name' => $settingModel->get('company_name') ?? 'Shipping Cargo Management',
            'company_logo' => $settingModel->get('company_logo'),
            'company_tagline' => $settingModel->get('company_tagline')
        ];

        $data = [
            'company' => $companySettings
        ];

        return view('auth/login', $data);
    }

    public function doLogin()
    {
        $model = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember');

        $user = $model->where('username', $username)
            ->where('status', 'active')
            ->first();

        if ($user && password_verify($password, $user['password'])) {
            $sessionData = [
                'user_id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role'],
                'profile_picture' => $user['profile_picture'], // Add this
                'isLoggedIn' => true
            ];
            $this->session->set($sessionData);

            $db = \Config\Database::connect();
            $db->query("UPDATE users SET last_login = NOW() WHERE id = ?", [$user['id']]);

            $this->logActivity('LOGIN', "User {$username} logged in successfully");

            return redirect()->to('/dashboard')->with('success', 'Welcome back, ' . $user['username']);
        } else {
            $this->logActivity('LOGIN_FAILED', "Failed login attempt for username: {$username}");
            return redirect()->back()->with('error', 'Invalid username or password');
        }
    }

    public function logout()
    {
        $username = $this->session->get('username');
        $this->logActivity('LOGOUT', "User {$username} logged out");
        setcookie('remember_token', '', time() - 3600, '/');
        $this->session->destroy();
        return redirect()->to('/auth/login')->with('success', 'You have been logged out successfully');
    }

    public function profile()
    {
        $data = [
            'title' => 'My Profile',
            'user' => (new UserModel())->find($this->session->get('user_id'))
        ];
        return view('auth/profile', $data);
    }

    public function updateProfile()
    {
        $model = new UserModel();
        $userId = $this->session->get('user_id');
        $user = $model->find($userId);

        $rules = [
            'username' => 'required|min_length[3]',
            'email' => 'required|valid_email'
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
            $rules['confirm_password'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email')
        ];

        if ($this->request->getPost('password')) {
            $updateData['password'] = $this->request->getPost('password');
        }

        if ($model->update($userId, $updateData)) {
            $this->session->set('username', $updateData['username']);
            $this->session->set('email', $updateData['email']);
            $this->logActivity('PROFILE_UPDATE', "User updated their profile");
            return redirect()->back()->with('success', 'Profile updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to update profile');
        }
    }

    public function changePassword()
    {
        $model = new UserModel();
        $userId = $this->session->get('user_id');
        $user = $model->find($userId);

        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        if (!password_verify($currentPassword, $user['password'])) {
            return redirect()->back()->with('error', 'Current password is incorrect');
        }

        if ($newPassword !== $confirmPassword) {
            return redirect()->back()->with('error', 'New passwords do not match');
        }

        if (strlen($newPassword) < 6) {
            return redirect()->back()->with('error', 'Password must be at least 6 characters');
        }

        if ($model->update($userId, ['password' => $newPassword])) {
            $this->logActivity('PASSWORD_CHANGE', "User changed their password");
            return redirect()->back()->with('success', 'Password changed successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to change password');
        }
    }

    public function forgotPassword()
    {
        $settingModel = new \App\Models\SettingModel();
        $companySettings = [
            'company_name' => $settingModel->get('company_name') ?? 'ShipCargo',
            'company_logo' => $settingModel->get('company_logo'),
            'company_tagline' => $settingModel->get('company_tagline'),
            'company_phone' => $settingModel->get('company_phone'),
            'company_email' => $settingModel->get('company_email'),
            'company_address' => $settingModel->get('company_address'),
            'company_website' => $settingModel->get('company_website')
        ];

        $data = [
            'company' => $companySettings
        ];

        return view('auth/forgot_password', $data);
    }

    public function sendResetLink()
    {
        $email = $this->request->getPost('email');

        if (empty($email)) {
            return redirect()->back()->with('error', 'Please enter your email address');
        }

        $userModel = new UserModel();
        $resetData = $userModel->generateResetToken($email);

        if (!$resetData) {
            return redirect()->back()->with('success', 'If your email is registered, you will receive a password reset link.');
        }

        $emailSent = $this->sendResetEmail($resetData['email'], $resetData['username'], $resetData['token']);

        if ($emailSent) {
            return redirect()->back()->with('success', 'Password reset link has been sent to your email.');
        } else {
            return redirect()->back()->with('error', 'Failed to send email. Please try again later.');
        }
    }

    private function sendResetEmail($email, $username, $token)
    {
        $settingModel = new \App\Models\SettingModel();
        $companyName = $settingModel->get('company_name') ?? 'Shipping Cargo Management';

        $resetLink = base_url('auth/resetPassword/' . $token);

        $subject = 'Password Reset Request - ' . $companyName;

        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #0f172a; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; border: 1px solid #e9ecef; }
                .button { 
                    background: #0f172a; 
                    color: white; 
                    padding: 12px 24px; 
                    text-decoration: none; 
                    border-radius: 8px;
                    display: inline-block;
                    margin: 12px 0;
                }
                .footer { text-align: center; font-size: 12px; color: #6c757d; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Password Reset Request</h2>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$username}</strong>,</p>
                    <p>We received a request to reset your password for your {$companyName} account.</p>
                    <p>Click the button below to reset your password:</p>
                    <div style='text-align: center;'>
                        <a href='{$resetLink}' class='button'>Reset Password</a>
                    </div>
                    <p>This link will expire in <strong>1 hour</strong>.</p>
                    <p>If you didn't request this, please ignore this email.</p>
                    <hr>
                    <p style='font-size: 12px; color: #6c757d;'>If the button doesn't work, copy and paste this link:</p>
                    <p style='font-size: 11px; word-break: break-all;'>{$resetLink}</p>
                </div>
                <div class='footer'>
                    &copy; " . date('Y') . " {$companyName}. All rights reserved.
                </div>
            </div>
        </body>
        </html>
        ";

        // Use environment or database settings
        $useEnv = getenv('EMAIL_FROM_ENV') == 1;

        if ($useEnv) {
            $smtpHost = getenv('SMTP_HOST') ?: 'localhost';
            $smtpPort = intval(getenv('SMTP_PORT') ?: 1025);
            $smtpUser = getenv('SMTP_USER') ?: '';
            $smtpPass = getenv('SMTP_PASS') ?: '';
            $smtpEncryption = getenv('SMTP_ENCRYPTION') ?: 'none';
            $fromEmail = getenv('EMAIL_FROM_ADDRESS') ?: 'noreply@shippingcargo.com';
            $fromName = getenv('EMAIL_FROM_NAME') ?: $companyName;
        } else {
            $smtpHost = $settingModel->get('smtp_host') ?: 'localhost';
            $smtpPort = intval($settingModel->get('smtp_port') ?: 1025);
            $smtpUser = $settingModel->get('smtp_user') ?: '';
            $smtpPass = $settingModel->get('smtp_pass') ?: '';
            $smtpEncryption = $settingModel->get('smtp_encryption') ?: 'none';
            $fromEmail = $settingModel->get('email_from_address') ?: ($settingModel->get('company_email') ?? 'noreply@shippingcargo.com');
            $fromName = $settingModel->get('email_from_name') ?: $companyName;
        }

        // Check if PHPMailer is installed
        if (!class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
            // Fallback to showing the reset link in browser (development only)
            log_message('error', 'PHPMailer not installed. Please run: composer require phpmailer/phpmailer');
            return false;
        }

        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

            // Server settings
            $mail->isSMTP();
            $mail->Host = $smtpHost;
            $mail->Port = $smtpPort;
            $mail->SMTPAuth = !empty($smtpUser);

            if (!empty($smtpUser)) {
                $mail->Username = $smtpUser;
                $mail->Password = $smtpPass;
            }

            // Disable encryption for MailHog
            if ($smtpEncryption === 'none' || empty($smtpEncryption)) {
                $mail->SMTPSecure = false;
                $mail->SMTPAutoTLS = false;
            } else {
                $mail->SMTPSecure = $smtpEncryption;
            }

            // Timeout settings
            $mail->Timeout = 30;
            $mail->SMTPKeepAlive = false;

            // Recipients
            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($email);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;
            $mail->AltBody = strip_tags($message);

            $result = $mail->send();
            return $result;

        } catch (\Exception $e) {
            log_message('error', 'PHPMailer Error: ' . $e->getMessage());
            return false;
        }
    }

    public function resetPassword($token)
    {
        $userModel = new UserModel();
        $user = $userModel->verifyResetToken($token);

        if (!$user) {
            return redirect()->to('/auth/login')->with('error', 'Invalid or expired reset link. Please request a new one.');
        }

        $settingModel = new \App\Models\SettingModel();
        $companySettings = [
            'company_name' => $settingModel->get('company_name') ?? 'ShipCargo',
            'company_logo' => $settingModel->get('company_logo'),
            'company_tagline' => $settingModel->get('company_tagline'),
            'company_phone' => $settingModel->get('company_phone'),
            'company_email' => $settingModel->get('company_email'),
            'company_address' => $settingModel->get('company_address'),
            'company_website' => $settingModel->get('company_website')
        ];

        $data = [
            'title' => 'Reset Password',
            'token' => $token,
            'company' => $companySettings
        ];

        return view('auth/reset_password', $data);
    }

    public function updatePassword()
    {
        $token = $this->request->getPost('token');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');

        $rules = [
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $userModel = new UserModel();
        $user = $userModel->verifyResetToken($token);

        if (!$user) {
            return redirect()->to('/auth/login')->with('error', 'Invalid or expired reset link. Please request a new one.');
        }

        $userModel->resetPassword($token, $password);

        return redirect()->to('/auth/login')->with('success', 'Your password has been reset successfully. Please login with your new password.');
    }


    public function uploadProfilePicture()
    {
        $userId = $this->session->get('user_id');
        $file = $this->request->getFile('profile_picture');

        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Please select a valid image file');
        }

        // Validation rules
        $rules = [
            'profile_picture' => [
                'uploaded[profile_picture]',
                'is_image[profile_picture]',
                'mime_in[profile_picture,image/jpg,image/jpeg,image/png,image/gif,image/webp]',
                'max_size[profile_picture,2048]', // 2MB max
                'max_dims[profile_picture,1024,1024]'
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        // Generate unique filename
        $newName = 'user_' . $userId . '_' . time() . '.' . $file->getExtension();

        // Move file to uploads folder
        $uploadPath = FCPATH . 'uploads/profile_pictures/';

        // Create directory if not exists
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // Delete old profile picture if exists
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId);
        if ($user['profile_picture'] && file_exists($uploadPath . $user['profile_picture'])) {
            unlink($uploadPath . $user['profile_picture']);
        }

        // Upload new file
        if ($file->move($uploadPath, $newName)) {
            // Update database
            $userModel->update($userId, ['profile_picture' => $newName]);

            // Update session
            $this->session->set('profile_picture', $newName);

            $this->logActivity('PROFILE_PICTURE_UPDATED', "User updated their profile picture");

            return redirect()->back()->with('success', 'Profile picture updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to upload profile picture');
        }
    }

    public function removeProfilePicture()
    {
        $userId = $this->session->get('user_id');
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId);

        $uploadPath = FCPATH . 'uploads/profile_pictures/';

        if ($user['profile_picture'] && file_exists($uploadPath . $user['profile_picture'])) {
            unlink($uploadPath . $user['profile_picture']);
        }

        $userModel->update($userId, ['profile_picture' => null]);
        $this->session->remove('profile_picture');

        $this->logActivity('PROFILE_PICTURE_REMOVED', "User removed their profile picture");

        return redirect()->back()->with('success', 'Profile picture removed successfully');
    }


}