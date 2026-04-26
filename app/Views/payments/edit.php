<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Edit Payment<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .form-section {
        background: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e9ecef;
    }
    .section-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f0f0f0;
        color: #2c3e50;
    }
    .section-title i {
        margin-right: 8px;
        color: #667eea;
    }
    .readonly-field {
        background: #f8f9fa;
        cursor: not-allowed;
    }
    .alert-info {
        background: #e3f2fd;
        border-left: 4px solid #2196f3;
        padding: 15px;
        border-radius: 8px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-pencil-square"></i> Edit Payment</h2>
        <p class="text-muted mb-0">Update payment details</p>
    </div>
    <div>
        <a href="<?= base_url('payments') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Payments
        </a>
    </div>
</div>

<?php if(session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle"></i>
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form action="<?= base_url('payments/update/' . $payment['id']) ?>" method="post">
    <?= csrf_field() ?>
    
    <!-- Payment Information -->
    <div class="form-section">
        <div class="section-title">
            <i class="bi bi-receipt"></i> Payment Information
        </div>
        
        <div class="alert alert-info mb-3">
            <i class="bi bi-info-circle"></i>
            <strong>Reference Number:</strong> <?= $payment['reference_no'] ?>
            <br>
            <small>Reference number cannot be changed</small>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label required">Customer</label>
                <select name="customer_id" class="form-select" required>
                    <option value="">-- Select Customer --</option>
                    <?php foreach($customers as $customer): ?>
                    <option value="<?= $customer['id'] ?>" <?= $payment['customer_id'] == $customer['id'] ? 'selected' : '' ?>>
                        <?= $customer['customer_name'] ?>
                        <?php if($customer['total_outstanding'] > 0): ?>
                            (Outstanding: $<?= number_format($customer['total_outstanding'], 2) ?>)
                        <?php endif; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label required">Cargo</label>
                <input type="text" class="form-control readonly-field" value="<?= $cargo['cargo_no'] ?? 'N/A' ?> - <?= $cargo['description'] ?? '' ?>" readonly disabled>
                <small class="text-muted">Cargo cannot be changed</small>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label required">Amount Paid (USD)</label>
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" name="amount_paid" class="form-control" step="0.01" value="<?= old('amount_paid', $payment['amount_paid']) ?>" required>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label required">Payment Date</label>
                <input type="date" name="payment_date" class="form-control" value="<?= old('payment_date', $payment['payment_date']) ?>" required>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label required">Payment Method</label>
                <select name="payment_method" class="form-select" required>
                    <option value="CASH" <?= $payment['payment_method'] == 'CASH' ? 'selected' : '' ?>>💰 Cash</option>
                    <option value="BANK TRANSFER" <?= $payment['payment_method'] == 'BANK TRANSFER' ? 'selected' : '' ?>>🏦 Bank Transfer</option>
                    <option value="CHECK" <?= $payment['payment_method'] == 'CHECK' ? 'selected' : '' ?>>📝 Check</option>
                    <option value="MOBILE MONEY" <?= $payment['payment_method'] == 'MOBILE MONEY' ? 'selected' : '' ?>>📱 Mobile Money</option>
                </select>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Reference No (Original)</label>
                <input type="text" class="form-control readonly-field" value="<?= $payment['reference_no'] ?>" readonly disabled>
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Additional notes..."><?= old('notes', $payment['notes']) ?></textarea>
            </div>
        </div>
    </div>
    
    <!-- Submit Buttons -->
    <div class="mt-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-save"></i> Update Payment
        </button>
        <a href="<?= base_url('payments') ?>" class="btn btn-outline-secondary px-4">
            <i class="bi bi-x-circle"></i> Cancel
        </a>
    </div>
</form>

<?= $this->endSection() ?>