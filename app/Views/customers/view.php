<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Customer Details<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    /* Clean Card Styles - No Background Colors */
    .clean-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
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
    
    /* Customer Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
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
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
    }
    
    /* Financial Summary Cards */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        text-align: center;
    }
    
    .summary-card {
        padding: 16px;
        border-radius: 12px;
        background: #f8f9fa;
    }
    
    .summary-label {
        font-size: 11px;
        text-transform: uppercase;
        color: #6c757d;
        margin-bottom: 8px;
    }
    
    .summary-value {
        font-size: 24px;
        font-weight: 700;
    }
    
    .summary-value.primary { color: #667eea; }
    .summary-value.success { color: #28a745; }
    .summary-value.danger { color: #dc3545; }
    
    /* Tables */
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table thead th {
        text-align: left;
        padding: 12px 8px;
        font-size: 12px;
        font-weight: 600;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e9ecef;
    }
    
    .data-table tbody td {
        padding: 12px 8px;
        font-size: 13px;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }
    
    .data-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    /* Status Badges */
    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-PENDING { background: #fff3e0; color: #ff9800; }
    .status-SHIPPED { background: #e3f2fd; color: #2196f3; }
    .status-ARRIVED { background: #e8f5e9; color: #4caf50; }
    .status-DELIVERED { background: #e0f2f1; color: #009688; }
    .status-RECEIVED { background: #c8e6c9; color: #2e7d32; }
    
    /* Pricing Rows */
    .pricing-row-item {
        padding: 2px 0;
        font-size: 12px;
    }
    .unit-price {
        font-family: monospace;
    }
    
    /* Buttons */
    .btn-outline-clean {
        background: transparent;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        transition: all 0.2s;
    }
    
    .btn-outline-clean:hover {
        background: #f8f9fa;
        border-color: #667eea;
    }
    
    /* Print Styles */
    @media print {
        .no-print {
            display: none !important;
        }
        .clean-card {
            box-shadow: none;
            border: 1px solid #ddd;
            page-break-inside: avoid;
        }
    }
    
    @media (max-width: 768px) {
        .summary-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .data-table thead {
            display: none;
        }
        .data-table tbody td {
            display: block;
            padding: 8px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 no-print">
    <div>
        <h2 class="mb-1"><i class="bi bi-person-badge"></i> Customer Details</h2>
        <p class="text-muted mb-0">Complete customer information and transaction history</p>
    </div>
    <div>
        <button onclick="window.print()" class="btn btn-outline-clean">
            <i class="bi bi-printer"></i> Print Page
        </button>
        <a href="<?= base_url('customers') ?>" class="btn btn-outline-clean">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<!-- Customer Information Card -->
<div class="clean-card">
    <div class="card-title">
        <i class="bi bi-person"></i> Customer Information
    </div>
    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Customer Name</div>
            <div class="info-value"><?= $customer['customer_name'] ?></div>
        </div>
        <div class="info-item">
            <div class="info-label">Customer ID</div>
            <div class="info-value">#<?= $customer['id'] ?></div>
        </div>
        <div class="info-item">
            <div class="info-label">Phone Number</div>
            <div class="info-value"><?= $customer['phone'] ?? '-' ?></div>
        </div>
        <div class="info-item">
            <div class="info-label">Email Address</div>
            <div class="info-value"><?= $customer['email'] ?? '-' ?></div>
        </div>
        <div class="info-item">
            <div class="info-label">Address</div>
            <div class="info-value"><?= $customer['address'] ?? '-' ?></div>
        </div>
        <div class="info-item">
            <div class="info-label">Member Since</div>
            <div class="info-value"><?= date('F d, Y', strtotime($customer['created_at'])) ?></div>
        </div>
    </div>
</div>

<!-- Financial Summary -->
<div class="clean-card">
    <div class="card-title">
        <i class="bi bi-currency-dollar"></i> Financial Summary
    </div>
    <div class="summary-grid">
        <div class="summary-card">
            <div class="summary-label">Total Cargo Value</div>
            <div class="summary-value primary">$<?= number_format($total_cargo_value, 2) ?></div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Total Paid</div>
            <div class="summary-value success">$<?= number_format($total_paid, 2) ?></div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Outstanding Balance</div>
            <div class="summary-value danger">$<?= number_format($outstanding, 2) ?></div>
        </div>
    </div>
</div>

<!-- Cargo History - Complete Table -->
<div class="clean-card">
    <div class="card-title">
        <i class="bi bi-truck"></i> Cargo History
    </div>
    
    <?php if(count($cargo_items) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>CARGO NO</th>
                        <th>CUSTOMER</th>
                        <th>DESCRIPTION</th>
                        <th>QTY</th>
                        <th>CBM</th>
                        <th>UNIT PRICE</th>
                        <th>AMOUNT</th>
                        <th>TOTAL CBM</th>
                        <th>TOTAL USD</th>
                        <th>STATUS</th>
                        <th class="no-print">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cargo_items as $item): ?>
                        <?php 
                            $pricingCount = isset($item['pricing']) ? count($item['pricing']) : 1;
                            $rowspan = $pricingCount > 0 ? $pricingCount : 1;
                        ?>
                        <!-- Main Cargo Row -->
                        <tr>
                            <td rowspan="<?= $rowspan ?>"><strong><?= $item['cargo_no'] ?></strong></td>
                            <td rowspan="<?= $rowspan ?>"><?= $item['customer_name'] ?></td>
                            <td rowspan="<?= $rowspan ?>"><?= $item['description'] ?></td>
                            <td rowspan="<?= $rowspan ?>"><?= $item['quantity'] ?></td>
                            <td rowspan="<?= $rowspan ?>"><?= number_format($item['cbm'], 3) ?> m³</td>
                            
                            <?php if(isset($item['pricing']) && count($item['pricing']) > 0): ?>
                                <?php $first = true; ?>
                                <?php foreach($item['pricing'] as $price): ?>
                                    <?php if(!$first): ?>
                                        <tr>
                                    <?php endif; ?>
                                    <td class="unit-price">$<?= number_format($price['unit_price_usd'], 3) ?></td>
                                    <td>$<?= number_format($price['amount_usd'], 2) ?></td>
                                    <?php if($first): ?>
                                        <td rowspan="<?= $rowspan ?>"><?= number_format($item['total_cbm'], 3) ?> m³</td>
                                        <td rowspan="<?= $rowspan ?>"><strong>$<?= number_format($item['total_usd'], 2) ?></strong></td>
                                        <td rowspan="<?= $rowspan ?>">
                                            <span class="status-badge status-<?= $item['status'] ?>">
                                                <?= $item['status'] ?>
                                            </span>
                                        </td>
                                        <td rowspan="<?= $rowspan ?>" class="no-print">
                                            <button onclick="printReceipt(<?= $item['id'] ?>, '<?= $item['cargo_no'] ?>')" class="btn-outline-clean" style="padding: 4px 8px;">
                                                <i class="bi bi-receipt"></i> Receipt
                                            </button>
                                        </td>
                                    <?php endif; ?>
                                    <?php $first = false; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <td>-</td>
                                <td>-</td>
                                <td><?= number_format($item['total_cbm'], 3) ?> m³</td>
                                <td><strong>$<?= number_format($item['total_usd'], 2) ?></strong></td>
                                <td>
                                    <span class="status-badge status-<?= $item['status'] ?>">
                                        <?= $item['status'] ?>
                                    </span>
                                </td>
                                <td class="no-print">
                                    <button onclick="printReceipt(<?= $item['id'] ?>, '<?= $item['cargo_no'] ?>')" class="btn-outline-clean" style="padding: 4px 8px;">
                                        <i class="bi bi-receipt"></i> Receipt
                                    </button>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot style="background: #f8f9fa;">
                    <tr>
                        <th colspan="8" class="text-end">GRAND TOTAL:</th>
                        <th><strong>$<?= number_format($total_cargo_value, 2) ?></strong></th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center text-muted py-4">
            <i class="bi bi-inbox" style="font-size: 48px;"></i>
            <p class="mt-2 mb-0">No cargo history for this customer</p>
        </div>
    <?php endif; ?>
</div>

<!-- Payment History -->
<div class="clean-card">
    <div class="card-title">
        <i class="bi bi-receipt"></i> Payment History
    </div>
    
    <?php if(count($payments) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Reference No</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($payments as $payment): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($payment['payment_date'])) ?></td>
                        <td><strong>$<?= number_format($payment['amount_paid'], 2) ?></strong></td>
                        <td><?= $payment['payment_method'] ?></td>
                        <td><?= $payment['reference_no'] ?? '-' ?></td>
                        <td><?= substr($payment['notes'] ?? '-', 0, 40) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot style="background: #f8f9fa;">
                    <tr>
                        <th colspan="1" class="text-end">Total Paid:</th>
                        <th><strong>$<?= number_format($total_paid, 2) ?></strong></th>
                        <th colspan="3"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center text-muted py-4">
            <i class="bi bi-receipt" style="font-size: 48px;"></i>
            <p class="mt-2 mb-0">No payment history for this customer</p>
        </div>
    <?php endif; ?>
    
    <div class="mt-3 no-print">
        <a href="<?= base_url('payments/create/' . $customer['id']) ?>" class="btn-outline-clean">
            <i class="bi bi-plus-circle"></i> Record Payment
        </a>
    </div>
</div>

<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: none;">
                <h5 class="modal-title"><i class="bi bi-receipt"></i> Cargo Receipt</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="receiptContent">
                <!-- Receipt content loaded via AJAX -->
            </div>
            <div class="modal-footer" style="border-top: none;">
                <button class="btn-outline-clean" onclick="printReceiptOnly()">
                    <i class="bi bi-printer"></i> Print Receipt
                </button>
                <button type="button" class="btn-outline-clean" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function printReceipt(cargoId, cargoNo) {
    $.ajax({
        url: '<?= base_url("cargo/getReceipt") ?>/' + cargoId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                let pricingHtml = '';
                response.pricing.forEach(function(price) {
                    pricingHtml += `
                        <div class="receipt-row">
                            <span>Unit Price:</span>
                            <span>$${parseFloat(price.unit_price_usd).toFixed(3)}</span>
                        </div>
                        <div class="receipt-row">
                            <span>Amount:</span>
                            <span>$${parseFloat(price.amount_usd).toFixed(2)}</span>
                        </div>
                    `;
                });
                
                let receiptHtml = `
                    <div class="receipt-container" id="receiptPrint" style="padding: 20px; font-family: monospace;">
                        <div class="receipt-header" style="text-align: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px dashed #ddd;">
                            <div class="receipt-title" style="font-size: 18px; font-weight: bold;">CARGO RECEIPT</div>
                            <div class="receipt-subtitle" style="font-size: 12px; color: #666;">Cargo No: ${cargoNo}</div>
                            <div class="receipt-subtitle" style="font-size: 12px; color: #666;">Date: ${new Date().toLocaleDateString()}</div>
                        </div>
                        <div class="receipt-row" style="display: flex; justify-content: space-between; padding: 6px 0;">
                            <span>Customer:</span>
                            <strong>${response.customer_name}</strong>
                        </div>
                        <div class="receipt-row" style="display: flex; justify-content: space-between; padding: 6px 0;">
                            <span>Container:</span>
                            <span>${response.container_no}</span>
                        </div>
                        <div class="receipt-row" style="display: flex; justify-content: space-between; padding: 6px 0;">
                            <span>Description:</span>
                            <span>${response.description}</span>
                        </div>
                        <div class="receipt-row" style="display: flex; justify-content: space-between; padding: 6px 0;">
                            <span>Quantity:</span>
                            <span>${response.quantity}</span>
                        </div>
                        <div class="receipt-row" style="display: flex; justify-content: space-between; padding: 6px 0;">
                            <span>CBM:</span>
                            <span>${parseFloat(response.cbm).toFixed(3)} m³</span>
                        </div>
                        <hr style="margin: 10px 0;">
                        ${pricingHtml}
                        <hr style="margin: 10px 0;">
                        <div class="receipt-row" style="display: flex; justify-content: space-between; padding: 6px 0; border-top: 1px solid #ddd; margin-top: 10px; padding-top: 10px; font-weight: bold;">
                            <span>TOTAL USD:</span>
                            <strong>$${parseFloat(response.total_usd).toFixed(2)}</strong>
                        </div>
                        <div class="receipt-row" style="display: flex; justify-content: space-between; padding: 6px 0;">
                            <span>Total CBM:</span>
                            <span>${parseFloat(response.total_cbm).toFixed(3)} m³</span>
                        </div>
                        <div class="receipt-row" style="display: flex; justify-content: space-between; padding: 6px 0;">
                            <span>Status:</span>
                            <span>${response.status}</span>
                        </div>
                        <div class="receipt-footer" style="text-align: center; margin-top: 20px; font-size: 10px; color: #999;">
                            <hr>
                            Thank you for your business!
                        </div>
                    </div>
                `;
                
                $('#receiptContent').html(receiptHtml);
                $('#receiptModal').modal('show');
                
                // Store for printing
                window.currentReceipt = receiptHtml;
            } else {
                Swal.fire('Error', 'Failed to load receipt data', 'error');
            }
        }
    });
}

function printReceiptOnly() {
    var printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Cargo Receipt</title>
            <style>
                body { font-family: monospace; padding: 20px; margin: 0; }
                .receipt-container { max-width: 500px; min-width:400px; margin: 0 auto; }
                .receipt-header { text-align: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px dashed #ddd; }
                .receipt-title { font-size: 18px; font-weight: bold; }
                .receipt-row { display: flex; justify-content: space-between; padding: 5px 0; }
                hr { margin: 10px 0; }
                .receipt-footer { text-align: center; margin-top: 20px; font-size: 10px; }
            </style>
        </head>
        <body>
            ${window.currentReceipt}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}
</script>
<?= $this->endSection() ?>