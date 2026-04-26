<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?= $company['company_name'] ?? 'Shipping Cargo Management' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #f5f7fa;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            max-width: 1120px;
            display: flex;
            background: white;
            border-radius: 32px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        
        /* Left Panel - Brand Section */
        .brand-panel {
            flex: 1;
            background: #0f172a;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        
        .brand-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        
        .brand-logo {
            position: relative;
            z-index: 1;
        }
        
        .brand-logo-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            backdrop-filter: blur(10px);
        }
        
        .brand-logo-icon i {
            font-size: 28px;
            color: white;
        }
        
        .brand-title {
            color: white;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 12px;
            line-height: 1.2;
        }
        
        .brand-subtitle {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            line-height: 1.5;
            max-width: 280px;
        }
        
        .brand-features {
            margin-top: 48px;
            position: relative;
            z-index: 1;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
        }
        
        .feature-item i {
            width: 20px;
            color: #38bdf8;
            font-size: 18px;
        }
        
        .brand-footer {
            position: relative;
            z-index: 1;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.4);
        }
        
        /* Right Panel - Login Form */
        .form-panel {
            flex: 1;
            padding: 56px 48px;
            background: white;
        }
        
        .form-header {
            margin-bottom: 40px;
        }
        
        .form-header h2 {
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }
        
        .form-header p {
            font-size: 14px;
            color: #64748b;
        }
        
        /* Alert Styles */
        .alert-custom {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #991b1b;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-custom i {
            font-size: 16px;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 8px;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 18px;
            transition: color 0.2s;
        }
        
        .input-wrapper input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
            background: white;
        }
        
        .input-wrapper input:focus {
            outline: none;
            border-color: #0f172a;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.05);
        }
        
        .input-wrapper input:focus + i {
            color: #0f172a;
        }
        
        /* Checkbox */
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }
        
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 13px;
            color: #475569;
        }
        
        .checkbox-label input {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #0f172a;
        }
        
        .forgot-link {
            font-size: 13px;
            color: #0f172a;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.2s;
        }
        
        .forgot-link:hover {
            opacity: 0.7;
        }
        
        /* Submit Button */
        .btn-login {
            width: 100%;
            padding: 14px;
            background: #0f172a;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-login:hover {
            background: #1e293b;
            transform: translateY(-1px);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        /* Divider */
        .divider {
            text-align: center;
            margin: 32px 0 24px;
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 100%;
            height: 1px;
            background: #e2e8f0;
        }
        
        .divider span {
            background: white;
            padding: 0 12px;
            position: relative;
            font-size: 12px;
            color: #94a3b8;
        }
        
        /* Demo Credentials */
        .demo-credentials {
            background: #f8fafc;
            border-radius: 12px;
            padding: 16px;
            margin-top: 24px;
        }
        
        .demo-title {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .demo-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            padding: 6px 0;
            color: #64748b;
        }
        
        .demo-row code {
            background: #e2e8f0;
            padding: 2px 8px;
            border-radius: 6px;
            font-family: monospace;
            font-size: 11px;
            color: #0f172a;
        }
        
        /* Responsive */
        @media (max-width: 900px) {
            .login-container {
                flex-direction: column;
                max-width: 480px;
            }
            .brand-panel {
                padding: 32px;
            }
            .brand-features {
                margin-top: 32px;
            }
            .form-panel {
                padding: 40px 32px;
            }
        }
        
        @media (max-width: 480px) {
            .form-panel {
                padding: 32px 24px;
            }
            .form-header h2 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Panel - Brand Section -->
        <div class="brand-panel">
            <div>
                <div class="brand-logo">
                    <div class="brand-logo-icon">
                        <?php if(!empty($company['company_logo'])): ?>
                            <img src="<?= $company['company_logo'] ?>" alt="Logo" style="width: 32px; height: 32px; object-fit: contain;">
                        <?php else: ?>
                            <i class="bi bi-box-seam"></i>
                        <?php endif; ?>
                    </div>
                    <div class="brand-title">
                        <?= $company['company_name'] ?? 'ShipCargo' ?>
                    </div>
                    <div class="brand-subtitle">
                        <?= $company['company_tagline'] ?? 'Complete container and cargo management solution' ?>
                    </div>
                </div>
                
                <div class="brand-features">
                    <div class="feature-item">
                        <i class="bi bi-box"></i>
                        <span>Container Tracking</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-truck"></i>
                        <span>Cargo Management</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-currency-dollar"></i>
                        <span>Payment Processing</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-graph-up"></i>
                        <span>Real-time Reports</span>
                    </div>
                </div>
            </div>
            
            <div class="brand-footer">
                &copy; <?= date('Y') ?> <?= $company['company_name'] ?? 'ShipCargo' ?>
            </div>
        </div>
        
        <!-- Right Panel - Login Form -->
        <div class="form-panel">
            <div class="form-header">
                <h2>Welcome back</h2>
                <p>Enter your credentials to access your account</p>
            </div>
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert-custom">
                    <i class="bi bi-exclamation-circle"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
            
            <form action="<?= base_url('auth/dologin') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label>Username</label>
                    <div class="input-wrapper">
                        <i class="bi bi-person"></i>
                        <input type="text" name="username" placeholder="Enter your username" required autofocus>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>
                
                <div class="checkbox-wrapper">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="<?= base_url('auth/forgotPassword') ?>" class="forgot-link">Forgot password?</a>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Sign in
                </button>
            </form>
            
            <div class="divider">
                <span>Demo Credentials</span>
            </div>
            
            <div class="demo-credentials">
                <div class="demo-title">
                    <i class="bi bi-info-circle"></i>
                    Test Account
                </div>
                <div class="demo-row">
                    <span>Username:</span>
                    <code>admin</code>
                </div>
                <div class="demo-row">
                    <span>Password:</span>
                    <code>password</code>
                </div>
            </div>
            
            <?php if(!empty($company['company_phone']) || !empty($company['company_email'])): ?>
                <div style="margin-top: 24px; text-align: center; font-size: 12px; color: #94a3b8;">
                    <?php if(!empty($company['company_phone'])): ?>
                        <i class="bi bi-telephone"></i> <?= $company['company_phone'] ?>
                    <?php endif; ?>
                    <?php if(!empty($company['company_email'])): ?>
                        &nbsp;|&nbsp; <i class="bi bi-envelope"></i> <?= $company['company_email'] ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>