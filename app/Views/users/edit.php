<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Edit User<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .form-container {
        background: white;
        border-radius: 16px;
        padding: 28px;
        border: 1px solid #eef2f6;
    }
    
    .page-header {
        margin-bottom: 24px;
    }
    .page-header h2 {
        font-size: 24px;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 4px;
    }
    .page-header p {
        color: #6c757d;
        font-size: 14px;
    }
    
    .form-label {
        font-weight: 500;
        font-size: 13px;
        margin-bottom: 6px;
        color: #334155;
    }
    .required:after {
        content: '*';
        color: #dc2626;
        margin-left: 4px;
    }
    
    .form-control, .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14px;
        transition: all 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }
    .form-control[readonly] {
        background: #f8fafc;
        color: #64748b;
    }
    
    .help-text {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 5px;
    }
    
    .info-box {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 24px;
        border: 1px solid #eef2f6;
    }
    .info-box-title {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .info-box-value {
        font-size: 14px;
        color: #1e293b;
    }
    
    .btn-primary-clean {
        background: #667eea;
        border: none;
        border-radius: 10px;
        padding: 10px 24px;
        font-weight: 500;
        transition: all 0.2s;
        color: white;
    }
    .btn-primary-clean:hover {
        background: #5a67d8;
        transform: translateY(-1px);
    }
    
    .btn-secondary-clean {
        background: transparent;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 24px;
        font-weight: 500;
        transition: all 0.2s;
        color: #64748b;
    }
    .btn-secondary-clean:hover {
        background: #f8fafc;
        border-color: #667eea;
        color: #667eea;
    }
    
    .alert-clean {
        background: #fef2f2;
        border-left: 3px solid #dc2626;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 24px;
        color: #991b1b;
        font-size: 13px;
    }
    .alert-clean i {
        margin-right: 8px;
    }
    
    .divider {
        border-top: 1px solid #eef2f6;
        margin: 20px 0;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h2>Edit User</h2>
    <p>Update user account information</p>
</div>

<div class="form-container">
    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert-clean">
            <i class="bi bi-exclamation-circle"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2" style="padding-left: 20px;">
                <?php foreach(session()->getFlashdata('errors') as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <!-- User Info Box -->
    <div class="info-box">
        <div class="info-box-title">User Information</div>
        <div class="row">
            <div class="col-md-6">
                <div class="info-box-value">
                    <strong>User ID:</strong> #<?= $user['id'] ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-box-value">
                    <strong>Member Since:</strong> <?= date('d M Y', strtotime($user['created_at'])) ?>
                </div>
            </div>
        </div>
    </div>
    
    <form action="<?= base_url('users/update/' . $user['id']) ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label required">Username</label>
                <input type="text" name="username" class="form-control" value="<?= old('username', $user['username']) ?>" placeholder="e.g., johndoe" required>
                <div class="help-text">Unique username for login</div>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label required">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= old('email', $user['email']) ?>" placeholder="user@example.com" required>
                <div class="help-text">Used for notifications and password reset</div>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                <div class="help-text">Minimum 6 characters. Only fill if you want to change password</div>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm new password">
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label required">Role</label>
                <select name="role" class="form-select" required>
                    <option value="staff" <?= $user['role'] == 'staff' ? 'selected' : '' ?>>Staff</option>
                    <option value="viewer" <?= $user['role'] == 'viewer' ? 'selected' : '' ?>>Viewer</option>
                    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
                <div class="help-text">
                    <i class="bi bi-info-circle"></i>
                    Admin: Full access | Staff: Limited access | Viewer: Read-only
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label required">Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" <?= $user['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $user['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
                <div class="help-text">Inactive users cannot log in</div>
            </div>
        </div>
        
        <div class="divider"></div>
        
        <div class="d-flex gap-3">
            <button type="submit" class="btn-primary-clean">
                <i class="bi bi-save"></i> Update User
            </button>
            <a href="<?= base_url('users') ?>" class="btn-secondary-clean">
                <i class="bi bi-x-circle"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>