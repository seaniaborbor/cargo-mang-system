<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Edit Cargo<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .form-section {
        background: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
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
    .form-label {
        font-weight: 500;
        font-size: 13px;
        margin-bottom: 6px;
        color: #495057;
    }
    .required::after {
        content: '*';
        color: #dc3545;
        margin-left: 4px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .help-text {
        font-size: 11px;
        color: #6c757d;
        margin-top: 4px;
    }
    .pricing-table th {
        background: #f8f9fa;
        font-weight: 600;
        font-size: 13px;
        padding: 12px;
    }
    .btn-outline-add {
        border: 1px dashed #dee2e6;
        background: #f8f9fa;
        transition: all 0.2s;
    }
    .btn-outline-add:hover {
        border-color: #667eea;
        background: #f0f3ff;
    }
    .readonly-field {
        background: #f8f9fa;
        cursor: not-allowed;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-pencil-square"></i> Edit Cargo</h2>
        <p class="text-muted mb-0">
            Container: <strong><?= $container['container_no'] ?></strong> | 
            Cargo No: <strong><?= $cargo['cargo_no'] ?></strong>
        </p>
    </div>
    <div>
        <a href="<?= base_url('containers/view/' . $container['id']) ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Container
        </a>
    </div>
</div>

<!-- Error Alerts -->
<?php if(session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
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

<form action="<?= base_url('cargo/update/' . $cargo['id']) ?>" method="post" id="cargoForm">
    <?= csrf_field() ?>
    
    <!-- Section 1: Customer Information -->
    <div class="form-section">
        <div class="section-title">
            <i class="bi bi-person"></i> Customer Information
        </div>
        <div class="row">
            <div class="col-md-12">
                <label class="form-label required">Customer</label>
                <select name="customer_id" class="form-select" required>
                    <option value="">-- Select Customer --</option>
                    <?php foreach($customers as $customer): ?>
                        <option value="<?= $customer['id'] ?>" <?= $cargo['customer_id'] == $customer['id'] ? 'selected' : '' ?>>
                            <?= strtoupper($customer['customer_name']) ?> 
                            (ID: <?= $customer['id'] ?> | Tel: <?= $customer['phone'] ?? 'N/A' ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
    
    <!-- Section 2: Cargo Details -->
    <div class="form-section">
        <div class="section-title">
            <i class="bi bi-box"></i> Cargo Details
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Cargo No</label>
                <input type="text" class="form-control readonly-field" value="<?= $cargo['cargo_no'] ?>" readonly disabled>
                <div class="help-text">Cargo number cannot be changed</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label required">Description</label>
                <input type="text" name="description" class="form-control" value="<?= old('description', $cargo['description']) ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label required">Quantity</label>
                <input type="text" name="quantity" class="form-control" value="<?= old('quantity', $cargo['quantity']) ?>" required>
                <div class="help-text">e.g., 6B, 5CTN, 10PCS</div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label required">CBM (per unit)</label>
                <input type="number" name="cbm" class="form-control" step="0.001" value="<?= old('cbm', $cargo['cbm']) ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label required">Total CBM</label>
                <input type="number" name="total_cbm" class="form-control" step="0.001" value="<?= old('total_cbm', $cargo['total_cbm']) ?>" required>
            </div>
        </div>
    </div>
    
    // Section 3: Pricing Entries
    <div class="form-section">
        <div class="section-title">
            <i class="bi bi-currency-dollar"></i> Pricing Entries
        </div>
        <div class="table-responsive">
            <table class="table pricing-table">
                <thead>
                    <tr>
                        <th width="45%">Unit Price (USD)</th>
                        <th width="45%">Amount (USD)</th>
                        <th width="10%"></th>
                    </tr>
                </thead>
                <tbody id="pricingRows">
                    <?php if(!empty($cargo['pricing'])): ?>
                        <?php foreach($cargo['pricing'] as $pricing): ?>
                            <tr class="pricing-row">
                                <td>
                                    <input type="number" name="unit_price_usd[]" class="form-control" step="0.001" value="<?= $pricing['unit_price_usd'] ?>" required>
                                </td>
                                <td>
                                    <input type="number" name="amount_usd[]" class="form-control" step="0.01" value="<?= $pricing['amount_usd'] ?>" required>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePricingRow(this)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="pricing-row">
                            <td>
                                <input type="number" name="unit_price_usd[]" class="form-control" step="0.001" placeholder="e.g., 270.000" required>
                            </td>
                            <td>
                                <input type="number" name="amount_usd[]" class="form-control" step="0.01" placeholder="e.g., 576.72" required>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePricingRow(this)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <button type="button" class="btn btn-sm btn-outline-add mt-2" onclick="addPricingRow()">
            <i class="bi bi-plus-circle"></i> Add Pricing Row
        </button>
        <div class="help-text mt-2">Add multiple rows for different unit prices</div>
    </div>
    
    <!-- Section 4: Total Summary -->
    <div class="form-section">
        <div class="section-title">
            <i class="bi bi-calculator"></i> Total Summary
        </div>
        <div class="row">
            <div class="col-md-6 mx-auto">
                <label class="form-label required">Total USD</label>
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" name="total_usd" class="form-control form-control-lg" step="0.01" value="<?= old('total_usd', $cargo['total_usd']) ?>" required>
                </div>
                <div class="help-text">Total amount for this cargo</div>
            </div>
        </div>
    </div>
    
    <!-- Form Actions -->
    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-save"></i> Update Cargo
        </button>
        <a href="<?= base_url('containers/view/' . $container['id']) ?>" class="btn btn-outline-secondary px-4">
            <i class="bi bi-x-circle"></i> Cancel
        </a>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function addPricingRow() {
    const rowHtml = `
        <tr class="pricing-row">
            <td>
                <input type="number" name="unit_price_usd[]" class="form-control" step="0.001" placeholder="e.g., 270.000">
            </td>
            <td>
                <input type="number" name="amount_usd[]" class="form-control" step="0.01" placeholder="e.g., 576.72">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePricingRow(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `;
    document.getElementById('pricingRows').insertAdjacentHTML('beforeend', rowHtml);
}

function removePricingRow(btn) {
    const row = btn.closest('tr');
    const rowCount = document.querySelectorAll('#pricingRows tr').length;
    
    if (rowCount > 1) {
        row.remove();
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Cannot Remove',
            text: 'You must keep at least one pricing row',
            confirmButtonColor: '#667eea'
        });
    }
}
</script>
<?= $this->endSection() ?>