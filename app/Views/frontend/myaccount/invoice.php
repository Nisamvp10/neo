<?php
if (!function_exists('money_format_custom')) {
    helper('moneyformat');
}
if (!function_exists('getappdata')) {
    helper('settings');
}

$safeOrderNo = trim((string) ($orderNumber ?? ($order['order_number'] ?? '')));
$pageTitle = $order ? ('Invoice #' . $safeOrderNo) : 'Invoice Not Found';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?> | <?= esc($company['name'] ?? 'Neon Stories') ?></title>
    <link rel="shortcut icon" href="<?= base_url('public/assets/template/assets/images/favicon.png'); ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/template/assets/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('public/assets/template/assets/css/all.min.css'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --inv-bg: #0f172a;
            --inv-surface: #ffffff;
            --inv-border: #e2e8f0;
            --inv-text: #0f172a;
            --inv-muted: #64748b;
            --inv-accent: #0891b2;
            --inv-accent-soft: #ecfeff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f1f5f9;
            color: var(--inv-text);
            -webkit-font-smoothing: antialiased;
        }

        /* Action Toolbar (Screen Only) */
        .invoice-toolbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #0b0f19;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            padding: 12px 16px;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.16);
        }

        .invoice-toolbar-inner {
            max-width: 920px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .inv-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .inv-btn-back {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.16);
            color: #f8fafc;
        }

        .inv-btn-back:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
        }

        .inv-toolbar-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .inv-print-hint {
            color: #94a3b8;
            font-size: 12px;
            margin-right: 4px;
        }

        .inv-btn-print {
            background: #1e293b;
            border-color: #334155;
            color: #f8fafc;
        }

        .inv-btn-print:hover {
            background: #334155;
            color: #ffffff;
        }

        .inv-btn-pdf {
            background: #00e5ff;
            border-color: #00e5ff;
            color: #04131c;
        }

        .inv-btn-pdf:hover {
            background: #22d3ee;
            color: #04131c;
        }

        /* Main Invoice Sheet Wrapper */
        .invoice-page-wrap {
            max-width: 920px;
            margin: 28px auto 48px;
            padding: 0 16px;
        }

        .invoice-sheet {
            background: var(--inv-surface);
            border: 1px solid var(--inv-border);
            border-radius: 14px;
            box-shadow: 0 16px 42px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            padding: 36px 40px;
        }

        .invoice-top-band {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            padding-bottom: 24px;
            border-bottom: 2px solid #0f172a;
        }

        .company-brand {
            max-width: 420px;
        }

        .company-logo {
            max-height: 54px;
            width: auto;
            margin-bottom: 10px;
            display: block;
            object-fit: contain;
        }

        .company-name {
            font-size: 20px;
            font-weight: 800;
            color: var(--inv-text);
            margin: 0 0 6px;
        }

        .company-meta {
            font-size: 13px;
            line-height: 1.6;
            color: var(--inv-muted);
            margin: 0;
        }

        .invoice-heading-box {
            text-align: right;
        }

        .invoice-label {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--inv-accent-soft);
            color: var(--inv-accent);
            border: 1px solid #a5f3fc;
            margin-bottom: 8px;
        }

        .invoice-main-title {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin: 0 0 8px;
            color: var(--inv-text);
        }

        .invoice-order-id {
            font-size: 15px;
            font-weight: 700;
            color: var(--inv-text);
            margin: 0 0 4px;
        }

        .invoice-date-text {
            font-size: 13px;
            color: var(--inv-muted);
            margin: 0;
        }

        /* Status & Reference Grid */
        .invoice-meta-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin: 24px 0;
            padding: 16px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid var(--inv-border);
        }

        .meta-cell-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--inv-muted);
            margin-bottom: 4px;
        }

        .meta-cell-value {
            font-size: 13px;
            font-weight: 700;
            color: var(--inv-text);
            word-break: break-word;
        }

        .inv-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .inv-badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .inv-badge-warning {
            background: #fef9c3;
            color: #854d0e;
        }

        .inv-badge-info {
            background: #e0f2fe;
            color: #075985;
        }

        .inv-badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Bill To & Ship To */
        .invoice-parties {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .party-box {
            padding: 18px 20px;
            border: 1px solid var(--inv-border);
            border-radius: 10px;
            background: #ffffff;
        }

        .party-box-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--inv-accent);
            margin: 0 0 10px;
        }

        .party-name {
            font-size: 15px;
            font-weight: 700;
            color: var(--inv-text);
            margin: 0 0 6px;
        }

        .party-line {
            font-size: 13px;
            line-height: 1.55;
            color: #475569;
            margin: 0 0 3px;
            word-break: break-word;
        }

        /* Items Table */
        .invoice-table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--inv-border);
            border-radius: 10px;
            margin-bottom: 24px;
        }

        .invoice-items-table {
            width: 100%;
            min-width: 540px;
            border-collapse: collapse;
            margin: 0;
        }

        .invoice-items-table thead th {
            background: #0f172a;
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 12px 14px;
            text-align: left;
            border: none;
        }

        .invoice-items-table tbody td {
            padding: 14px;
            font-size: 13px;
            color: var(--inv-text);
            border-bottom: 1px solid var(--inv-border);
            vertical-align: middle;
        }

        .invoice-items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .item-sku {
            display: block;
            font-size: 11px;
            color: var(--inv-muted);
            margin-top: 2px;
        }

        .text-end-col {
            text-align: right !important;
        }

        .text-center-col {
            text-align: center !important;
        }

        /* Totals Summary */
        .invoice-summary-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 24px;
        }

        .invoice-note-box {
            flex: 1 1 280px;
            font-size: 12px;
            line-height: 1.6;
            color: var(--inv-muted);
            background: #f8fafc;
            border: 1px solid var(--inv-border);
            border-radius: 10px;
            padding: 14px 16px;
        }

        .invoice-note-box strong {
            display: block;
            color: var(--inv-text);
            margin-bottom: 4px;
        }

        .invoice-totals-box {
            flex: 0 1 320px;
            width: 100%;
            border: 1px solid var(--inv-border);
            border-radius: 10px;
            overflow: hidden;
            margin-left: auto;
        }

        .totals-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 16px;
            font-size: 13px;
            border-bottom: 1px solid var(--inv-border);
            color: #334155;
        }

        .totals-line:last-child {
            border-bottom: none;
        }

        .totals-line.grand-total {
            background: #0f172a;
            color: #ffffff;
            font-size: 16px;
            font-weight: 800;
            padding: 14px 16px;
        }

        .invoice-footer {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid var(--inv-border);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 10px;
            font-size: 12px;
            color: var(--inv-muted);
        }

        .invoice-not-found {
            text-align: center;
            padding: 48px 24px;
        }

        .invoice-not-found-icon {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: #fee2e2;
            color: #dc2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 16px;
        }

        @media (max-width: 767px) {
            .invoice-sheet {
                padding: 22px 18px;
                border-radius: 10px;
            }

            .invoice-heading-box {
                text-align: left;
            }

            .invoice-meta-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .invoice-parties {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .inv-print-hint {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .invoice-toolbar-inner {
                flex-direction: column;
                align-items: stretch;
            }

            .invoice-toolbar-actions {
                width: 100%;
            }

            .invoice-toolbar-actions .inv-btn {
                flex: 1 1 auto;
            }

            .invoice-meta-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }

            body {
                background: #ffffff !important;
                color: #000000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            .invoice-page-wrap {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .invoice-sheet {
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                padding: 0 !important;
            }

            .invoice-table-wrap {
                overflow: visible !important;
            }

            .invoice-items-table {
                min-width: 100% !important;
            }

            .invoice-items-table tr,
            .invoice-summary-row,
            .invoice-parties,
            .invoice-meta-grid {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <div class="invoice-toolbar no-print">
        <div class="invoice-toolbar-inner">
            <a href="<?= base_url('my-account#orders') ?>" class="inv-btn inv-btn-back" id="backToOrdersBtn">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to Order History</span>
            </a>

            <?php if (!empty($order)): ?>
                <div class="invoice-toolbar-actions">
                    <span class="inv-print-hint">Tip: Select &ldquo;Save as PDF&rdquo; as the print destination</span>
                    <button type="button" class="inv-btn inv-btn-print" id="printInvoiceBtn">
                        <i class="fa-solid fa-print"></i>
                        <span>Print Invoice</span>
                    </button>
                    <button type="button" class="inv-btn inv-btn-pdf" id="savePdfBtn">
                        <i class="fa-solid fa-file-pdf"></i>
                        <span>Save as PDF</span>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="invoice-page-wrap">
        <div class="invoice-sheet">
            <?php if (empty($order)): ?>
                <div class="invoice-not-found">
                    <div class="invoice-not-found-icon">
                        <i class="fa-solid fa-file-circle-xmark"></i>
                    </div>
                    <h2 class="h4 fw-bold mb-2">Invoice Not Found</h2>
                    <p class="text-muted mb-4">
                        We couldn&rsquo;t find an invoice matching order <strong>#<?= esc($safeOrderNo) ?></strong> for your account.
                    </p>
                    <a href="<?= base_url('my-account#orders') ?>" class="inv-btn inv-btn-pdf">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Return to Order History</span>
                    </a>
                </div>
            <?php else:
                $orderStatusRaw   = strtolower((string) ($order['status'] ?? 'pending'));
                $paymentStatusRaw = strtolower((string) ($order['payment_status'] ?? 'pending'));
                $paymentMethodRaw = (string) ($order['payment_method'] ?? 'Online');

                $orderBadgeClass = 'inv-badge-warning';
                if (in_array($orderStatusRaw, ['delivered', 'completed'], true)) {
                    $orderBadgeClass = 'inv-badge-success';
                } elseif (in_array($orderStatusRaw, ['confirmed', 'on-the-way', 'on the way'], true)) {
                    $orderBadgeClass = 'inv-badge-info';
                } elseif (in_array($orderStatusRaw, ['cancelled', '3'], true)) {
                    $orderBadgeClass = 'inv-badge-danger';
                }

                $payBadgeClass = ($paymentStatusRaw === 'paid') ? 'inv-badge-success' : (($paymentStatusRaw === 'unpaid' || $paymentStatusRaw === 'pending') ? 'inv-badge-warning' : 'inv-badge-danger');

                $orderStatusLabel = ($orderStatusRaw === '3') ? 'CANCELLED' : strtoupper($orderStatusRaw);
                $paymentStatusLabel = ($paymentStatusRaw === '3') ? 'CANCELLED' : strtoupper($paymentStatusRaw);

                $formattedDate = !empty($order['created_at'])
                    ? date('d M Y, h:i A', strtotime($order['created_at']))
                    : '-';

                $items = $order['items'] ?? [];
                $computedItemsSubtotal = 0.0;
                foreach ($items as $it) {
                    $qty = (int) ($it['quantity'] ?? 1);
                    $unit = (float) ($it['unit_price'] ?? 0);
                    $line = isset($it['total']) && is_numeric($it['total']) ? (float) $it['total'] : ($unit * $qty);
                    $computedItemsSubtotal += $line;
                }

                $subTotal  = (isset($order['sub_total']) && (float) $order['sub_total'] > 0) ? (float) $order['sub_total'] : $computedItemsSubtotal;
                $discount  = (float) ($order['discount'] ?? 0);
                $tax       = (float) ($order['tax'] ?? 0);
                $totalPaid = (float) ($order['total_amount'] ?? max(0, ($subTotal - $discount + $tax)));
            ?>
                <!-- Top Store & Invoice Header -->
                <div class="invoice-top-band">
                    <div class="company-brand">
                        <?php if (!empty($company['logo'])):
                            $logoSrc = filter_var($company['logo'], FILTER_VALIDATE_URL) ? $company['logo'] : base_url(ltrim($company['logo'], '/'));
                        ?>
                            <img src="<?= esc($logoSrc) ?>"
                                 alt="<?= esc($company['name']) ?>"
                                 class="company-logo"
                                 onerror="this.style.display='none'">
                        <?php endif; ?>
                        <h1 class="company-name"><?= esc($company['name']) ?></h1>
                        <p class="company-meta">
                            <?php
                            $companyAddrParts = array_filter([
                                $company['address'] ?? '',
                                $company['city'] ?? '',
                                $company['state'] ?? '',
                                $company['zip'] ?? '',
                            ]);
                            ?>
                            <?php if (!empty($companyAddrParts)): ?>
                                <?= esc(implode(', ', $companyAddrParts)) ?><br>
                            <?php endif; ?>
                            <?php if (!empty($company['phone'])): ?>
                                Phone: <?= esc($company['phone']) ?>
                            <?php endif; ?>
                            <?php if (!empty($company['phone']) && !empty($company['email'])): ?>
                                &nbsp;|&nbsp;
                            <?php endif; ?>
                            <?php if (!empty($company['email'])): ?>
                                Email: <?= esc($company['email']) ?>
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="invoice-heading-box">
                        <span class="invoice-label">Tax Invoice</span>
                        <h2 class="invoice-main-title">INVOICE</h2>
                        <p class="invoice-order-id">Invoice / Order #<?= esc($safeOrderNo) ?></p>
                        <p class="invoice-date-text">Issued On: <?= esc($formattedDate) ?></p>
                    </div>
                </div>

                <!-- Order Metadata Summary Strip -->
                <div class="invoice-meta-grid">
                    <div>
                        <span class="meta-cell-label">Order Status</span>
                        <span class="inv-badge <?= esc($orderBadgeClass) ?>">
                            <?= esc($orderStatusLabel) ?>
                        </span>
                    </div>
                    <div>
                        <span class="meta-cell-label">Payment Status</span>
                        <span class="inv-badge <?= esc($payBadgeClass) ?>">
                            <?= esc($paymentStatusLabel) ?>
                        </span>
                    </div>
                    <div>
                        <span class="meta-cell-label">Payment Method</span>
                        <span class="meta-cell-value"><?= esc(ucwords(str_replace('_', ' ', $paymentMethodRaw))) ?></span>
                    </div>
                    <div>
                        <span class="meta-cell-label">Total Paid</span>
                        <span class="meta-cell-value"><?= money_format_custom($totalPaid) ?></span>
                    </div>
                </div>

                <!-- Billing & Shipping Parties -->
                <div class="invoice-parties">
                    <div class="party-box">
                        <h3 class="party-box-title">Billed To</h3>
                        <p class="party-name"><?= esc($customer['name'] ?? 'Customer') ?></p>
                        <?php if (!empty($customer['email'])): ?>
                            <p class="party-line"><strong>Email:</strong> <?= esc($customer['email']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($customer['phone'])): ?>
                            <p class="party-line"><strong>Phone:</strong> <?= esc($customer['phone']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($order['gateway_order_id'])): ?>
                            <p class="party-line"><strong>Payment Ref:</strong> <?= esc($order['gateway_order_id']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="party-box">
                        <h3 class="party-box-title">Shipped To</h3>
                        <p class="party-name"><?= esc($shipping['name'] ?? ($customer['name'] ?? 'Customer')) ?></p>
                        <?php if (!empty($shipping['address'])): ?>
                            <p class="party-line"><?= esc($shipping['address']) ?></p>
                        <?php endif; ?>
                        <?php
                        $cityStateZip = array_filter([
                            $shipping['city'] ?? '',
                            $shipping['state'] ?? '',
                            $shipping['post'] ?? '',
                        ]);
                        ?>
                        <?php if (!empty($cityStateZip)): ?>
                            <p class="party-line"><?= esc(implode(', ', $cityStateZip)) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($shipping['country'])): ?>
                            <p class="party-line"><?= esc($shipping['country']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($shipping['phone'])): ?>
                            <p class="party-line"><strong>Phone:</strong> <?= esc($shipping['phone']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Line Items Table -->
                <div class="invoice-table-wrap">
                    <table class="invoice-items-table">
                        <thead>
                            <tr>
                                <th style="width: 48px;">#</th>
                                <th>Product Description</th>
                                <th class="text-center-col" style="width: 80px;">Qty</th>
                                <th class="text-end-col" style="width: 130px;">Unit Price</th>
                                <th class="text-end-col" style="width: 140px;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($items)): ?>
                                <?php foreach ($items as $idx => $item):
                                    $qty       = (int) ($item['quantity'] ?? 1);
                                    $unitPrice = (float) ($item['unit_price'] ?? 0);
                                    $lineTotal = (isset($item['total']) && is_numeric($item['total'])) ? (float) $item['total'] : ($unitPrice * $qty);
                                    $title     = !empty($item['product_title']) ? $item['product_title'] : ('Product #' . ($item['product_id'] ?? ''));
                                ?>
                                    <tr>
                                        <td><?= $idx + 1 ?></td>
                                        <td>
                                            <strong><?= esc($title) ?></strong>
                                            <?php if (!empty($item['sku'])): ?>
                                                <span class="item-sku">SKU: <?= esc($item['sku']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center-col"><?= $qty ?></td>
                                        <td class="text-end-col"><?= money_format_custom($unitPrice) ?></td>
                                        <td class="text-end-col"><strong><?= money_format_custom($lineTotal) ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Order line-item breakdown unavailable; total paid amount is reflected below.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Invoice Notes & Financial Summary -->
                <div class="invoice-summary-row">
                    <div class="invoice-note-box">
                        <strong>Terms &amp; Support</strong>
                        Thank you for shopping with <?= esc($company['name']) ?>. This is a computer-generated invoice and does not require a physical signature.
                        <?php if (!empty($order['shipping_order_id'])): ?>
                            <br>Shipment Reference: <strong><?= esc($order['shipping_order_id']) ?></strong>
                        <?php endif; ?>
                    </div>

                    <div class="invoice-totals-box">
                        <div class="totals-line">
                            <span>Subtotal</span>
                            <span><?= money_format_custom($subTotal) ?></span>
                        </div>
                        <?php if ($discount > 0): ?>
                            <div class="totals-line">
                                <span>Discount</span>
                                <span>- <?= money_format_custom($discount) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="totals-line">
                            <span>Tax / GST</span>
                            <span><?= money_format_custom($tax) ?></span>
                        </div>
                        <div class="totals-line grand-total">
                            <span>Total Paid</span>
                            <span><?= money_format_custom($totalPaid) ?></span>
                        </div>
                    </div>
                </div>

                <div class="invoice-footer">
                    <span>Order #<?= esc($safeOrderNo) ?></span>
                    <span><?= esc($company['name']) ?><?= !empty($company['email']) ? ' &bull; ' . esc($company['email']) : '' ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        (function () {
            var orderNo = <?= json_encode($safeOrderNo) ?>;
            var triggerPrint = function () {
                if (orderNo) {
                    document.title = 'Invoice-' + orderNo;
                }
                window.print();
            };

            var printBtn = document.getElementById('printInvoiceBtn');
            var savePdfBtn = document.getElementById('savePdfBtn');
            if (printBtn) printBtn.addEventListener('click', triggerPrint);
            if (savePdfBtn) savePdfBtn.addEventListener('click', triggerPrint);
        })();
    </script>
</body>
</html>
