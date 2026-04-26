<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>My Profile<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .profile-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #667eea;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .avatar-placeholder {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
    .avatar-placeholder i {
        font-size: 60px;
        color: white;
    }
    .upload-btn-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
    }
    .upload-btn-wrapper input[type=file] {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }
    .profile-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #eef2f6;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h2><i class="bi bi-person-circle"></i> My Profile</h2>
    <p class="text-muted">Manage your account information</p>
</div>

<div class="row">
    <!-- Profile Picture Column -->
    <div class="col-md-4">
        <div class="profile-card text-center">
            <div class="mb-4">
                <?php 
                $profilePic = $user['profile_picture'] ?? '';
                if(!empty($profilePic) && file_exists(FCPATH . 'uploads/profile_pictures/' . $profilePic)): 
                ?>
                    <img src="<?= base_url('uploads/profile_pictures/' . $profilePic) ?>" class="profile-avatar" alt="Profile Picture">
                <?php else: ?>
                    <div class="avatar-placeholder">
                        <i class="bi bi-person-circle"></i>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="mb-3">
                <form action="<?= base_url('auth/uploadProfilePicture') ?>" method="post" enctype="multipart/form-data" class="d-inline">
                    <?= csrf_field() ?>
                    <div class="upload-btn-wrapper btn btn-outline-primary mb-2">
                        <i class="bi bi-upload"></i> Upload Photo
                        <input type="file" name="profile_picture" accept="image/*" onchange="this.form.submit()">
                    </div>
                </form>
                
                <?php if(!empty($user['profile_picture'])): ?>
                    <a href="<?= base_url('auth/removeProfilePicture') ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to remove your profile picture?')">
                        <i class="bi bi-trash"></i> Remove
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="mt-3">
                <h4><?= $user['username'] ?></h4>
                <p class="text-muted">
                    <span class="badge bg-<?= $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'staff' ? 'warning' : 'secondary') ?>">
                        <?= strtoupper($user['role']) ?>
                    </span>
                </p>
                <p>
                    <i class="bi bi-envelope"></i> <?= $user['email'] ?><br>
                    <i class="bi bi-calendar"></i> Member since: <?= date('M d, Y', strtotime($user['created_at'])) ?>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Update Profile Form Column -->
    <div class="col-md-8">
        <!-- Update Profile Form -->
        <div class="profile-card mb-4">
            <h5><i class="bi bi-pencil-square"></i> Edit Profile</h5>
            <hr>
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <?= $error ?><br>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form action="<?= base_url('auth/updateProfile') ?>" method="post">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= old('username', $user['username']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= old('email', $user['email']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">New Password (leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update Profile
                </button>
            </form>
        </div>
        
        <!-- Change Password Form -->
        <div class="profile-card">
            <h5><i class="bi bi-lock"></i> Change Password</h5>
            <hr>
            <form action="<?= base_url('auth/changePassword') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-key"></i> Change Password
                </button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>