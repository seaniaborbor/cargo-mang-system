<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Edit Customer<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h2><i class="bi bi-pencil-square"></i> Edit Customer</h2>
    <p class="text-muted">Update customer information</p>
</div>

<div class="table-container">
    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <?= $error ?><br>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form action="<?= base_url('customers/update/' . $customer['id']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label">Customer Name *</label>
                <input type="text" name="customer_name" class="form-control" value="<?= old('customer_name', $customer['customer_name']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?= old('phone', $customer['phone']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= old('email', $customer['email']) ?>">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3"><?= old('address', $customer['address']) ?></textarea>
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Customer
            </button>
            <a href="<?= base_url('customers') ?>" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>