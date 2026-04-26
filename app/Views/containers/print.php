<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: white;
            padding: 30px;
        }
        
        .print-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Company Header */
        .company-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #667eea;
        }
        .company-name {
            font-size: 24px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        .company-details {
            font-size: 12px;
            color: #6c757d;
        }
        
        /* Document Title */
        .document-title {
            text-align: center;
            margin-bottom: 25px;
        }
        .document-title h3 {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
        }
        .document-title p {
            color: #6c757d;
            font-size: 13px;
        }
        
        /* Info Sections */
        .info-section {
            margin-bottom: 25px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }
        .section-header {
            background: #f8f9fa;
            padding: 10px 15px;
            font-weight: 600;
            font-size: 14px;
            border-bottom: 1px solid #dee2e6;
        }
        .section-header i {
            margin-right: 8px;
            color: #667eea;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            padding: 15px;
        }
        .info-item {
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 6px;
        }
        .info-label {
            font-size: 10px;
            text-transform: uppercase;
            color: #6c757d;
            letter-spacing: 0.5px;
        }
        .info-value {
            font-size: 14px;
            font-weight: 500;
            color: #2c3e50;
        }
        
        /* Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th {
            background: #f8f9fa;
            padding: 10px 8px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            border: 1px solid #dee2e6;
            text-align: left;
        }
        .data-table td {
            padding: 8px;
            font-size: 12px;
            border: 1px solid #dee2e6;
        }
        .data-table .total-row {
            background: #f8f9fa;
            font-weight: 600;
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
        }
        .status-LOADING { background: #fff3e0; color: #ff9800; }
        .status-INTRANSIT { background: #e3f2fd; color: #2196f3; }
        .status-ARRIVED { background: #e8f5e9; color: #4caf50; }
        .status-DELIVERED { background: #e0f2f1; color: #009688; }
        .status-DEPARTED { background: #f3e5f5; color: #9c27b0; }
        .status-PENDING { background: #fff3e0; color: #ff9800; }
        .status-SHIPPED { background: #e3f2fd; color: #2196f3; }
        .status-RECEIVED { background: #c8e6c9; color: #2e7d32; }
        
        /* Summary Box */
        .summary-box {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
        
        .footer-note {
            text-align: center;
            font-size: 10px;
            color: #999;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
        }
        
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none;
            }
            .info-section {
                break-inside: avoid;
            }
        }
        
        /* Pricing cell */
        .pricing-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .pricing-list li {
            padding: 2px 0;
        }
        
        .text-end {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .fw-bold {
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="print-container">
        <!-- Company Header -->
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
        
        <!-- Document Title -->
        <div class="document-title">
            <h3>CONTAINER DETAILS REPORT</h3>
            <p>Generated on <?= date('F d, Y H:i:s') ?></p>
        </div>
        
        <!-- Container Information -->
        <div class="info-section">
            <div class="section-header">
                <i class="bi bi-box"></i> Container Information
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Container Number</div>
                    <div class="info-value"><?= $container['container_no'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Seal Number</div>
                    <div class="info-value"><?= $container['seal_no'] ?? '-' ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Loading Date</div>
                    <div class="info-value"><?= date('d M Y', strtotime($container['loading_date'])) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Estimated Arrival (ETA)</div>
                    <div class="info-value"><?= date('d M Y', strtotime($container['eta'])) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Consignee</div>
                    <div class="info-value"><?= $container['consignee_name'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Telephone</div>
                    <div class="info-value"><?= $container['tel'] ?? '-' ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Destination</div>
                    <div class="info-value"><?= $container['destination'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="status-badge status-<?= str_replace(' ', '', $container['status']) ?>">
                            <?= $container['status'] ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Cargo Items -->
        <div class="info-section">
            <div class="section-header">
                <i class="bi bi-truck"></i> Cargo Items
            </div>
            <div style="overflow-x: auto;">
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($cargo_items) > 0): ?>
                            <?php foreach($cargo_items as $item): ?>
                                <tr>
                                    <td><strong><?= $item['cargo_no'] ?></strong></a>
                                    <td><?= $item['customer_name'] ?></a>
                                    <td><?= $item['description'] ?></a>
                                    <td><?= $item['quantity'] ?></a>
                                    <td><?= number_format($item['cbm'], 3) ?> m³</a>
                                    <td>
                                        <?php if(!empty($item['pricing'])): ?>
                                            <?php foreach($item['pricing'] as $p): ?>
                                                $<?= number_format($p['unit_price_usd'], 3) ?><br>
                                            <?php endforeach; ?>
                                        <?php else: ?>-<?php endif; ?>
                                    </a>
                                    <td>
                                        <?php if(!empty($item['pricing'])): ?>
                                            <?php foreach($item['pricing'] as $p): ?>
                                                $<?= number_format($p['amount_usd'], 2) ?><br>
                                            <?php endforeach; ?>
                                        <?php else: ?>-<?php endif; ?>
                                    </a>
                                    <td><?= number_format($item['total_cbm'], 3) ?> m³</a>
                                    <td><strong>$<?= number_format($item['total_usd'], 2) ?></strong></a>
                                    <td>
                                        <span class="status-badge status-<?= $item['status'] ?>">
                                            <?= $item['status'] ?>
                                        </span>
                                    </a>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center">No cargo items found</a>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <th colspan="7" class="text-end">TOTALS:</th>
                            <th><?= number_format($total_cargo_cbm, 3) ?> m³</th>
                            <th>$<?= number_format($total_cargo_amount, 2) ?></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <!-- Summary Box -->
        <div class="summary-box">
            <div>
                <strong>Total Cargo Items:</strong> <?= count($cargo_items) ?>
            </div>
            <div>
                <strong>Total CBM:</strong> <?= number_format($total_cargo_cbm, 3) ?> m³
            </div>
            <div>
                <strong>Total Value:</strong> $<?= number_format($total_cargo_amount, 2) ?>
            </div>
        </div>
        
        <!-- Footer Note -->
        <div class="footer-note">
            <?= $company['invoice_footer'] ?? 'Thank you for your business!' ?>
        </div>
    </div>
    
    <div class="text-center no-print" style="margin-top: 20px;">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Print
        </button>
        <a href="<?= base_url('containers/view/' . $container['id']) ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</body>
</html>