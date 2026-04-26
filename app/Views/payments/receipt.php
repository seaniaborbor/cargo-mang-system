<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Payment Receipt<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .receipt-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        max-width: 450px;
        margin: 0 auto;
        border: 1px solid #e9ecef;
        font-family: monospace;
    }
    .company-header {
        text-align: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #667eea;
    }
    .company-name {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 5px;
    }
    .company-details {
        font-size: 10px;
        color: #6c757d;
    }
    .receipt-header {
        text-align: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px dashed #dee2e6;
    }
    .receipt-title {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 5px;
    }
    .receipt-subtitle {
        font-size: 12px;
        color: #6c757d;
    }
    .receipt-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 13px;
    }
    .receipt-total {
        border-top: 1px dashed #dee2e6;
        margin-top: 10px;
        padding-top: 10px;
        font-weight: bold;
    }
    .receipt-footer {
        text-align: center;
        margin-top: 20px;
        font-size: 10px;
        color: #999;
    }
    
    @media print {
        .no-print { display: none; }
        .receipt-card { box-shadow: none; padding: 0; }
        .company-header { border-bottom: 2px solid #ddd; }
        .sidebar, .top-navbar { display: none !important; }
        .main-content { margin: 0 !important; padding: 0 !important; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="receipt-card" id="receiptArea">
    <!-- Company Header -->
    <div class="company-header">
        <?php if(!empty($company['company_logo'])): ?>
            <img src="<?= $company['company_logo'] ?>" alt="Logo" style="max-height: 50px; margin-bottom: 8px;">
        <?php endif; ?>
        <div class="company-name"><?= $company['company_name'] ?? 'Shipping Cargo Management System' ?></div>
        <div class="company-details">
            <?= $company['company_address'] ?? '' ?><br>
            <?php if(!empty($company['company_phone'])): ?>Tel: <?= $company['company_phone'] ?><?php endif; ?>
            <?php if(!empty($company['company_email'])): ?> | Email: <?= $company['company_email'] ?><?php endif; ?>
        </div>
    </div>
    
    <div class="receipt-header">
        <div class="receipt-title">PAYMENT RECEIPT</div>
        <div class="receipt-subtitle">Transaction Confirmation</div>
    </div>
    
    <div class="receipt-row">
        <span>Receipt No:</span>
        <strong><?= $payment['reference_no'] ?? 'N/A' ?></strong>
    </div>
    <div class="receipt-row">
        <span>Date:</span>
        <span><?= date('d M Y', strtotime($payment['payment_date'])) ?></span>
    </div>
    
    <div class="receipt-row" style="margin-top: 10px;">
        <span>Customer:</span>
        <strong><?= $payment['customer_name'] ?? 'N/A' ?></strong>
    </div>
    <?php if(isset($payment['phone']) && $payment['phone']): ?>
    <div class="receipt-row">
        <span>Phone:</span>
        <span><?= $payment['phone'] ?></span>
    </div>
    <?php endif; ?>
    
    <div class="receipt-row" style="margin-top: 10px;">
        <span>Cargo No:</span>
        <span><?= $payment['cargo_no'] ?? '-' ?></span>
    </div>
    <div class="receipt-row">
        <span>Container:</span>
        <span><?= $payment['container_no'] ?? '-' ?></span>
    </div>
    <div class="receipt-row">
        <span>Description:</span>
        <span><?= $payment['cargo_description'] ?? $payment['description'] ?? '-' ?></span>
    </div>
    
    <div class="receipt-row" style="margin-top: 10px;">
        <span>Payment Method:</span>
        <span><?= $payment['payment_method'] ?? 'N/A' ?></span>
    </div>
    
    <div class="receipt-row receipt-total">
        <span>AMOUNT PAID:</span>
        <strong>$<?= number_format($payment['amount_paid'] ?? 0, 2) ?></strong>
    </div>
    
    <?php if(isset($payment['notes']) && $payment['notes']): ?>
    <div class="receipt-row" style="margin-top: 10px;">
        <span>Notes:</span>
        <span><?= $payment['notes'] ?></span>
    </div>
    <?php endif; ?>
    
    <div class="receipt-footer">
        <hr>
        <?= $company['invoice_footer'] ?? 'Thank you for your payment!' ?>
    </div>
</div>

<div class="text-center mt-3 no-print">
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer"></i> Print Receipt
    </button>
    <a href="<?= base_url('payments') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Payments
    </a>
</div>

<?= $this->endSection() ?>