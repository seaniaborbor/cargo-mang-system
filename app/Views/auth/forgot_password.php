<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | <?= $company['company_name'] ?? 'ShipCargo' ?></title>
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
        
        .forgot-container {
            width: 100%;
            max-width: 480px;
        }
        
        .forgot-card {
            background: white;
            border-radius: 32px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        
        .card-header {
            padding: 40px 40px 0 40px;
            text-align: center;
        }
        
        .company-logo {
            margin-bottom: 20px;
        }
        
        .company-logo img {
            max-height: 48px;
        }
        
        .company-name {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }
        
        .icon-circle {
            width: 64px;
            height: 64px;
            background: #f1f5f9;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .icon-circle i {
            font-size: 32px;
            color: #0f172a;
        }
        
        .card-header h4 {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }
        
        .card-header p {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 0;
        }
        
        .card-body {
            padding: 32px 40px 40px;
        }
        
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
        
        .btn-submit {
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
            margin-top: 8px;
        }
        
        .btn-submit:hover {
            background: #1e293b;
            transform: translateY(-1px);
        }
        
        .alert-custom {
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 24px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }
        
        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
        
        .back-link {
            text-align: center;
            margin-top: 24px;
        }
        
        .back-link a {
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }
        
        .back-link a:hover {
            color: #0f172a;
        }
        
        .contact-info {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #94a3b8;
        }
        
        @media (max-width: 480px) {
            .card-header {
                padding: 32px 24px 0;
            }
            .card-body {
                padding: 24px 24px 32px;
            }
            .card-header h4 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="forgot-container">
        <div class="forgot-card">
            <div class="card-header">
                <?php if(!empty($company['company_logo'])): ?>
                    <div class="company-logo">
                        <img src="<?= $company['company_logo'] ?>" alt="<?= $company['company_name'] ?>">
                    </div>
                <?php endif; ?>
                <!-- <div class="icon-circle">
                    <i class="bi bi-key"></i>
                </div> -->
                <h4>Forgot password?</h4>
                <p>No worries. We'll send you a reset link.</p>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert-custom alert-success">
                        <i class="bi bi-check-circle"></i>
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>
                
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert-custom alert-danger">
                        <i class="bi bi-exclamation-circle"></i>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                
                <form action="<?= base_url('auth/sendResetLink') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="form-group">
                        <label>Email address</label>
                        <div class="input-wrapper">
                            <i class="bi bi-envelope"></i>
                            <input type="email" name="email" placeholder="Enter your registered email" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-send"></i> Send reset link
                    </button>
                </form>
                
                <div class="back-link">
                    <a href="<?= base_url('auth/login') ?>">
                        <i class="bi bi-arrow-left"></i> Back to login
                    </a>
                </div>
                
                <?php if(!empty($company['company_phone']) || !empty($company['company_email'])): ?>
                    <div class="contact-info">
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
    </div>
</body>
</html>