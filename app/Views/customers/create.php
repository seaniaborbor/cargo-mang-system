<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Add Customer<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h2><i class="bi bi-person-plus"></i> Add New Customer</h2>
    <p class="text-muted">Enter customer information</p>
</div>

<div class="table-container">
    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <?= $error ?><br>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form action="<?= base_url('customers/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label">Customer Name *</label>
                <input type="text" name="customer_name" class="form-control" value="<?= old('customer_name') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?= old('phone') ?>" placeholder="e.g., 0778909091">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="customer@example.com">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3"><?= old('address') ?></textarea>
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Save Customer
            </button>
            <a href="<?= base_url('customers') ?>" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>