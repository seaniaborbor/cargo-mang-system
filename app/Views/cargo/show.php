<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Cargo Details<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .details-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e9ecef;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }
    .company-header {
        text-align: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #667eea;
    }
    .company-name {
        font-size: 22px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 5px;
    }
    .company-details {
        font-size: 12px;
        color: #6c757d;
    }
    .card-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f0f0f0;
        color: #2c3e50;
    }
    .card-title i {
        margin-right: 8px;
        color: #667eea;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
    .info-item {
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 8px;
    }
    .info-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
        margin-bottom: 4px;
    }
    .info-value {
        font-size: 15px;
        font-weight: 600;
        color: #2c3e50;
    }
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-PENDING { background: #fff3e0; color: #ff9800; }
    .status-SHIPPED { background: #e3f2fd; color: #2196f3; }
    .status-ARRIVED { background: #e8f5e9; color: #4caf50; }
    .status-DELIVERED { background: #e0f2f1; color: #009688; }
    .status-RECEIVED { background: #c8e6c9; color: #2e7d32; }
    
    .pricing-table {
        width: 100%;
        border-collapse: collapse;
    }
    .pricing-table th {
        background: #f8f9fa;
        padding: 12px;
        font-size: 12px;
        font-weight: 600;
        color: #2c3e50;
        border-bottom: 2px solid #dee2e6;
    }
    .pricing-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #f0f0f0;
    }
    .pricing-table tfoot td {
        background: #f8f9fa;
        font-weight: 600;
    }
    
    .btn-outline-clean {
        background: transparent;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 13px;
        transition: all 0.2s;
    }
    .btn-outline-clean:hover {
        background: #f8f9fa;
        border-color: #667eea;
    }
    
    .footer-note {
        text-align: center;
        font-size: 11px;
        color: #999;
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid #e9ecef;
    }
    
    @media print {
        .no-print { display: none !important; }
        .details-card { box-shadow: none; border: 1px solid #ddd; page-break-inside: avoid; }
        .company-header { border-bottom: 2px solid #ddd; }
        body { padding: 0; margin: 0; }
        .btn-outline-clean { display: none; }
        .main-content { margin: 0 !important; padding: 0 !important; }
        .sidebar, .top-navbar { display: none !important; }
    }
    
    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 no-print">
    <div>
        <h2 class="mb-1"><i class="bi bi-info-circle"></i> Cargo Details</h2>
        <p class="text-muted mb-0">Complete cargo information and pricing details</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-clean">
            <i class="bi bi-printer"></i> Print
        </button>
        <a href="<?= base_url('cargo') ?>" class="btn btn-outline-clean">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row" id="printArea">
    <!-- Company Header for Print -->
    <div class="col-12">
        <div class="details-card">
            <div class="company-header">
                <?php if(!empty($company['company_logo'])): ?>
                    <img src="<?= $company['company_logo'] ?>" alt="Logo" style="max-height: 60px; margin-bottom: 10px;">
                <?php endif; ?>
                <div class="company-name"><?= $company['company_name'] ?? 'Shipping Cargo Management System' ?></div>
                <div class="company-details">
                    <?= $company['company_address'] ?? '' ?><br>
                    <?php if(!empty($company['company_phone'])): ?>Tel: <?= $company['company_phone'] ?><?php endif; ?>
                    <?php if(!empty($company['company_email'])): ?> | Email: <?= $company['company_email'] ?><?php endif; ?>
                    <?php if(!empty($company['company_website'])): ?> | Web: <?= $company['company_website'] ?><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cargo Information Card -->
    <div class="col-md-6">
        <div class="details-card">
            <div class="card-title">
                <i class="bi bi-box-seam"></i> Cargo Information
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Cargo No</div>
                    <div class="info-value"><strong><?= $cargo['cargo_no'] ?></strong></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="status-badge status-<?= $cargo['status'] ?>">
                            <?= $cargo['status'] ?>
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Container No</div>
                    <div class="info-value"><?= $container['container_no'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Description</div>
                    <div class="info-value"><?= $cargo['description'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Quantity</div>
                    <div class="info-value"><?= $cargo['quantity'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">CBM (per unit)</div>
                    <div class="info-value"><?= number_format($cargo['cbm'], 3) ?> m³</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Total CBM</div>
                    <div class="info-value"><?= number_format($cargo['total_cbm'], 3) ?> m³</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Total USD</div>
                    <div class="info-value"><strong>$<?= number_format($cargo['total_usd'], 2) ?></strong></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Created Date</div>
                    <div class="info-value"><?= date('F d, Y H:i', strtotime($cargo['created_at'])) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Last Updated</div>
                    <div class="info-value"><?= date('F d, Y H:i', strtotime($cargo['updated_at'])) ?></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Customer Information Card -->
    <div class="col-md-6">
        <div class="details-card">
            <div class="card-title">
                <i class="bi bi-person"></i> Customer Information
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Customer Name</div>
                    <div class="info-value"><strong><?= $customer['customer_name'] ?></strong></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Customer ID</div>
                    <div class="info-value">#<?= $customer['id'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Phone</div>
                    <div class="info-value"><?= $customer['phone'] ?? '-' ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?= $customer['email'] ?? '-' ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Address</div>
                    <div class="info-value"><?= $customer['address'] ?? '-' ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Outstanding Balance</div>
                    <div class="info-value">
                        <span class="text-<?= ($customer['total_outstanding'] ?? 0) > 0 ? 'danger' : 'success' ?>">
                            $<?= number_format($customer['total_outstanding'] ?? 0, 2) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pricing Details Card -->
    <div class="col-12">
        <div class="details-card">
            <div class="card-title">
                <i class="bi bi-currency-dollar"></i> Pricing Details
            </div>
            <div class="table-responsive">
                <table class="pricing-table">
                    <thead>
                        <tr>
                            <th width="50%">Unit Price (USD)</th>
                            <th width="50%" class="text-end">Amount (USD)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($cargo['pricing'])): ?>
                            <?php foreach($cargo['pricing'] as $price): ?>
                            <tr>
                                <td>$<?= number_format($price['unit_price_usd'], 3) ?></a>
                                <td class="text-end"><strong>$<?= number_format($price['amount_usd'], 2) ?></strong></a>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="text-center text-muted">No pricing data available</a>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="text-end"><strong>GRAND TOTAL:</strong></a>
                            <td class="text-end"><strong>$<?= number_format($cargo['total_usd'], 2) ?></strong></a>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Footer Note -->
    <div class="col-12">
        <div class="footer-note">
            <?= $company['invoice_footer'] ?? 'Thank you for your business!' ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>