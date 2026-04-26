<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Add New User<?= $this->endSection() ?>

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
    
    .help-text {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 5px;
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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h2>Add New User</h2>
    <p>Create a new system user account</p>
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
    
    <form action="<?= base_url('users/store') ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label required">Username</label>
                <input type="text" name="username" class="form-control" value="<?= old('username') ?>" placeholder="e.g., johndoe" required>
                <div class="help-text">Unique username for login</div>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label required">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="user@example.com" required>
                <div class="help-text">Used for notifications and password reset</div>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label required">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                <div class="help-text">Minimum 6 characters</div>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label required">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label required">Role</label>
                <select name="role" class="form-select" required>
                    <option value="staff" <?= old('role') == 'staff' ? 'selected' : '' ?>>Staff</option>
                    <option value="viewer" <?= old('role') == 'viewer' ? 'selected' : '' ?>>Viewer</option>
                    <option value="admin" <?= old('role') == 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
                <div class="help-text">
                    <i class="bi bi-info-circle"></i>
                    Admin: Full access | Staff: Limited access | Viewer: Read-only
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label required">Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" <?= old('status') == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= old('status') == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
                <div class="help-text">Inactive users cannot log in</div>
            </div>
        </div>
        
        <div class="d-flex gap-3 mt-2">
            <button type="submit" class="btn-primary-clean">
                <i class="bi bi-save"></i> Create User
            </button>
            <a href="<?= base_url('users') ?>" class="btn-secondary-clean">
                <i class="bi bi-x-circle"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>