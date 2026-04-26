<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Record Payment<?= $this->endSection() ?>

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
    .cargo-card {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid #e9ecef;
    }
    .cargo-card:hover {
        background: #e9ecef;
        transform: translateX(5px);
        border-color: #667eea;
    }
    .cargo-card.selected {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }
    .cargo-card.selected .text-muted {
        color: #e0e0e0 !important;
    }
    .cargo-card.selected small {
        color: #e0e0e0 !important;
    }
    .amount-input-group {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
    }
    .payment-options {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }
    .payment-option {
        flex: 1;
        text-align: center;
        padding: 10px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .payment-option:hover {
        background: #f8f9fa;
        border-color: #667eea;
    }
    .payment-option.selected {
        background: #667eea;
        border-color: #667eea;
        color: white;
    }
    .balance-highlight {
        font-size: 14px;
        padding: 10px;
        border-radius: 8px;
        margin-top: 10px;
    }
    .balance-positive {
        background: #fff3e0;
        border-left: 4px solid #ff9800;
    }
    .balance-zero {
        background: #e8f5e9;
        border-left: 4px solid #4caf50;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-plus-circle"></i> Record Payment</h2>
        <p class="text-muted mb-0">Record customer payment against cargo (partial or full payment)</p>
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

<?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form action="<?= base_url('payments/store') ?>" method="post" id="paymentForm">
    <?= csrf_field() ?>
    <div id="amountWarning" class="alert alert-danger mt-2" style="display: none;"></div>
    <!-- Step 1: Customer Selection -->
    <div class="form-section">
        <div class="section-title">
            <i class="bi bi-person"></i> Step 1: Select Customer
        </div>
        <div class="row">
            <div class="col-md-12">
                <label class="form-label required">Customer</label>
                <select name="customer_id" id="customer_id" class="form-select" required>
                    <option value="">-- Select Customer --</option>
                    <?php foreach($customers as $customer): ?>
                    <option value="<?= $customer['id'] ?>" <?= $selected_customer == $customer['id'] ? 'selected' : '' ?>>
                        <?= $customer['customer_name'] ?> 
                        <?php if($customer['total_outstanding'] > 0): ?>
                            <span class="text-danger">(Outstanding: $<?= number_format($customer['total_outstanding'], 2) ?>)</span>
                        <?php else: ?>
                            <span class="text-success">(Fully Paid)</span>
                        <?php endif; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
    
    <!-- Step 2: Cargo Selection -->
    <div class="form-section" id="cargoSection" style="display: none;">
        <div class="section-title">
            <i class="bi bi-box"></i> Step 2: Select Cargo to Pay
        </div>
        <div id="cargoList"></div>
        <input type="hidden" name="cargo_id" id="cargo_id" required>
    </div>
    
    <!-- Step 3: Payment Details -->
    <div class="form-section" id="paymentSection" style="display: none;">
        <div class="section-title">
            <i class="bi bi-credit-card"></i> Step 3: Enter Payment Details
        </div>
        
        <!-- Selected Cargo Summary -->
        <div id="selectedCargoSummary" class="mb-3" style="display: none;">
            <div class="alert alert-info">
                <strong>Selected Cargo:</strong>
                <span id="selectedCargoNo"></span><br>
                <strong>Total Amount Due:</strong> $<span id="selectedCargoAmount">0.00</span>
            </div>
        </div>
        
        <!-- Payment Amount -->
        <div class="amount-input-group">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label required">Payment Amount (USD)</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text">$</span>
                        <input type="number" name="amount_paid" id="amount_paid" class="form-control" step="0.01" placeholder="0.00" required>
                    </div>
                    <div id="balanceInfo" class="balance-highlight balance-positive mt-2" style="display: none;">
                        <i class="bi bi-info-circle"></i> 
                        <span id="balanceMessage"></span>
                    </div>
                </div>
            </div>
            
            <!-- Quick Payment Options -->
            <div class="payment-options">
                <div class="payment-option" onclick="setPaymentAmount('full')">
                    <i class="bi bi-check-circle"></i><br>
                    <small>Full Payment</small>
                </div>
                <div class="payment-option" onclick="setPaymentAmount('half')">
                    <i class="bi bi-arrow-left-right"></i><br>
                    <small>50% Payment</small>
                </div>
                <div class="payment-option" onclick="setPaymentAmount('custom')">
                    <i class="bi bi-pencil"></i><br>
                    <small>Custom Amount</small>
                </div>
            </div>
        </div>
        
        <div class="row mt-3">
            <div class="col-md-6 mb-3">
                <label class="form-label required">Payment Date</label>
                <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label required">Payment Method</label>
                <select name="payment_method" class="form-select" required>
                    <option value="">-- Select Method --</option>
                    <option value="CASH">💰 Cash</option>
                    <option value="BANK TRANSFER">🏦 Bank Transfer</option>
                    <option value="CHECK">📝 Check</option>
                    <option value="MOBILE MONEY">📱 Mobile Money</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Reference Number</label>
                <input type="text" name="reference_no" class="form-control" placeholder="Check number, Transaction ID, etc.">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Notes (Optional)</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Additional notes about this payment..."></textarea>
            </div>
        </div>
    </div>
    
    <!-- Submit Buttons -->
    <div class="mt-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4" id="submitBtn" disabled>
            <i class="bi bi-save"></i> Record Payment
        </button>
        <a href="<?= base_url('payments') ?>" class="btn btn-outline-secondary px-4">
            <i class="bi bi-x-circle"></i> Cancel
        </a>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let selectedCargoAmount = 0;
let selectedCargoId = null;
let totalPaidSoFar = 0;

$('#customer_id').change(function() {
    var customerId = $(this).val();
    if (customerId) {
        $.ajax({
            url: '<?= base_url("payments/getUnpaidCargos") ?>',
            type: 'GET',
            data: { customer_id: customerId },
            dataType: 'json',
            success: function(response) {
                if (response.length > 0) {
                    var html = '';
                    response.forEach(function(cargo) {
                        html += `
                            <div class="cargo-card" data-id="${cargo.id}" data-amount="${cargo.total_usd}" data-cargo-no="${cargo.cargo_no}" data-paid="${cargo.total_paid || 0}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>Cargo: ${cargo.cargo_no}</strong><br>
                                        <small class="text-muted">${cargo.description || '-'} | Container: ${cargo.container_no}</small>
                                    </div>
                                    <div class="text-end">
                                        <div><strong>Total: $${parseFloat(cargo.total_usd).toFixed(2)}</strong></div>
                                        <div><small>Paid: $${parseFloat(cargo.total_paid || 0).toFixed(2)}</small></div>
                                        <div><small class="text-warning">Remaining: $${parseFloat(cargo.total_usd - (cargo.total_paid || 0)).toFixed(2)}</small></div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    $('#cargoList').html(html);
                    $('#cargoSection').show();
                    $('#paymentSection').hide();
                    $('#selectedCargoSummary').hide();
                    
                    $('.cargo-card').click(function() {
                        $('.cargo-card').removeClass('selected');
                        $(this).addClass('selected');
                        
                        selectedCargoId = $(this).data('id');
                        selectedCargoAmount = parseFloat($(this).data('amount'));
                        let cargoNo = $(this).data('cargo-no');
                        let totalPaid = parseFloat($(this).data('paid') || 0);
                        let remainingBalance = selectedCargoAmount - totalPaid;
                        
                        $('#cargo_id').val(selectedCargoId);
                        $('#selectedCargoNo').text(cargoNo);
                        $('#selectedCargoAmount').text(selectedCargoAmount.toFixed(2));
                        $('#selectedCargoSummary').show();
                        
                        // Update balance info
                        $('#balanceInfo').show();
                        $('#balanceMessage').html(`<i class="bi bi-info-circle"></i> Total: $${selectedCargoAmount.toFixed(2)} | Paid: $${totalPaid.toFixed(2)} | Remaining: $${remainingBalance.toFixed(2)}`);
                        $('#amount_paid').attr('max', remainingBalance);
                        $('#amount_paid').attr('placeholder', `Maximum: $${remainingBalance.toFixed(2)}`);
                        
                        $('#amount_paid').val('');
                        $('#submitBtn').prop('disabled', true);
                        $('#paymentSection').show();
                        
                        $('html, body').animate({ scrollTop: $('#paymentSection').offset().top }, 500);
                    });
                } else {
                    $('#cargoList').html('<div class="alert alert-warning">✅ No unpaid cargo found for this customer. All cargo items are fully paid.</div>');
                    $('#cargoSection').show();
                    $('#paymentSection').hide();
                }
            }
        });
    } else {
        $('#cargoSection').hide();
        $('#paymentSection').hide();
    }
});

// Real-time amount validation
$('#amount_paid').on('input', function() {
    let amount = parseFloat($(this).val());
    let maxAmount = parseFloat($(this).attr('max'));
    
    if (!isNaN(amount) && amount > 0) {
        if (amount > maxAmount) {
            $('#submitBtn').prop('disabled', true);
            $('#amountWarning').show();
            $('#amountWarning').html(`<i class="bi bi-exclamation-triangle"></i> Amount exceeds remaining balance! Maximum allowed: $${maxAmount.toFixed(2)}`);
        } else {
            $('#submitBtn').prop('disabled', false);
            $('#amountWarning').hide();
            let remaining = maxAmount - amount;
            if (remaining === 0) {
                $('#balanceInfo').removeClass('balance-positive').addClass('balance-zero');
                $('#balanceMessage').html(`<i class="bi bi-check-circle"></i> This cargo will be fully paid! Remaining balance after payment: $0.00`);
            } else {
                $('#balanceInfo').removeClass('balance-zero').addClass('balance-positive');
                $('#balanceMessage').html(`<i class="bi bi-info-circle"></i> After payment, remaining balance will be: $${remaining.toFixed(2)}`);
            }
        }
    } else {
        $('#submitBtn').prop('disabled', true);
        $('#amountWarning').hide();
    }
});

function setPaymentAmount(type) {
    let maxAmount = parseFloat($('#amount_paid').attr('max'));
    if (type === 'full') {
        $('#amount_paid').val(maxAmount.toFixed(2));
    } else if (type === 'half') {
        $('#amount_paid').val((maxAmount / 2).toFixed(2));
    } else if (type === 'custom') {
        $('#amount_paid').val('');
        $('#amount_paid').focus();
    }
    $('#amount_paid').trigger('input');
}
</script>
<?= $this->endSection() ?>