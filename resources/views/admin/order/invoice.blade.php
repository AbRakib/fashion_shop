@php
    $companyName = $setting->name ?? config('app.name', 'Commerce');
    $companyPhone = $setting->phone ?? null;
    $companyEmail = $setting->email ?? null;
    $companyAddress = $setting->address ?? null;
    $status = $order::INVOICE_STATUSS[$order->invoice_status] ?? 'Pending';
    $paidAmount = (float) ($order->paid_amount ?? $order->payments->sum('amount'));
    $subtotal = (float) ($order->subtotal ?? 0);
    $discount = (float) ($order->discount ?? 0);
    $shipping = (float) ($order->shipping_cost ?? 0) + (float) ($order->additional_shipping_cost ?? 0);
    $total = (float) ($order->total ?? 0);
    $due = (float) ($order->due_amount ?? max(0, $total - $paidAmount));
    $logoPath = public_path('admin/images/default_logo.webp');
    $money = fn ($amount) => 'BDT ' . number_format((float) $amount, 2);
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_no }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            color: #1f2937;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            line-height: 1.45;
        }
        @page {
            margin: 8px 8px 90px 8px;
        }
        h1, h2, p { margin: 0; }
        .invoice {
            padding: 28px 30px 12px;
            background: #ffffff;
        }
        .header {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px solid #2563eb;
            margin-bottom: 22px;
        }
        .header td { padding-bottom: 18px; vertical-align: top; }
        .brand { width: 100%; border-collapse: collapse; }
        .brand-logo { width: 66px; vertical-align: middle; }
        .brand-logo img {
            width: 58px;
            max-height: 58px;
            display: block;
        }
        .brand-copy { padding-left: 12px; vertical-align: middle; }
        .company-name {
            color: #111827;
            font-size: 23px;
            font-weight: 800;
        }
        .company-meta {
            margin-top: 4px;
            color: #64748b;
            font-size: 11px;
        }
        .invoice-heading { text-align: right; }
        .invoice-heading h1 {
            color: #2563eb;
            font-size: 34px;
            font-weight: 900;
            letter-spacing: 0;
        }
        .invoice-no {
            margin-top: 4px;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }
        .status {
            display: inline-block;
            margin-top: 10px;
            padding: 5px 12px;
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
        }
        .meta-grid, .party-grid, .items, .summary-grid, .summary, .payment-table, .footer-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-grid { margin-bottom: 20px; }
        .meta-grid td {
            width: 33.333%;
            padding: 12px 14px;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
            vertical-align: top;
        }
        .label {
            margin-bottom: 5px;
            color: #64748b;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .value {
            color: #111827;
            font-size: 13px;
            font-weight: 700;
        }
        .muted { color: #64748b; }
        .party-grid { margin-bottom: 22px; }
        .party-grid td {
            width: 50%;
            padding: 15px;
            border: 1px solid #e5e7eb;
            vertical-align: top;
        }
        .party-grid td + td { border-left: 0; }
        .party-name {
            margin-bottom: 5px;
            color: #111827;
            font-size: 15px;
            font-weight: 800;
        }
        .items th {
            padding: 10px 11px;
            border: 1px solid #dbeafe;
            background: #eff6ff;
            color: #1e40af;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .items td {
            padding: 12px 11px;
            border: 1px solid #e5e7eb;
            vertical-align: top;
        }
        .items tbody tr:nth-child(even) td { background: #f8fafc; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .product-name { color: #111827; font-weight: 800; }
        .variation { margin-top: 3px; color: #64748b; font-size: 11px; }
        .summary-grid { margin-top: 22px; }
        .summary-grid td { vertical-align: top; }
        .note-cell { width: 54%; padding-right: 22px; }
        .summary-cell { width: 46%; }
        .note-box {
            min-height: 96px;
            padding: 14px;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
        }
        .summary { border: 1px solid #e5e7eb; }
        .summary td {
            padding: 10px 13px;
            border-bottom: 1px solid #e5e7eb;
        }
        .summary tr:last-child td { border-bottom: 0; }
        .summary .total td {
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 15px;
            font-weight: 900;
        }
        .summary .due td {
            background: #fff7ed;
            color: #9a3412;
            font-size: 14px;
            font-weight: 900;
        }
        .payment-table { margin-top: 12px; font-size: 11px; }
        .payment-table th, .payment-table td {
            padding: 8px;
            border: 1px solid #e5e7eb;
        }
        .payment-table th {
            background: #f1f5f9;
            color: #334155;
            text-align: left;
            font-weight: 800;
        }
        .footer {
            position: fixed;
            left: 30px;
            right: 30px;
            bottom: 18px;
            padding-top: 16px;
            page-break-inside: avoid;
        }
        .footer-grid td {
            width: 50%;
            vertical-align: bottom;
        }
        .signature-line {
            width: 190px;
            padding-top: 8px;
            border-top: 1px solid #94a3b8;
            color: #64748b;
            font-size: 11px;
            text-align: center;
        }
        .signature-right { margin-left: auto; }
        .footer-note {
            margin-top: 18px;
            color: #64748b;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="invoice">
        <table class="header">
            <tr>
                <td style="width: 58%;">
                    <table class="brand">
                        <tr>
                            <td class="brand-logo"><img src="{{ $logoPath }}" alt="{{ $companyName }}"></td>
                            <td class="brand-copy">
                                <h2 class="company-name">{{ $companyName }}</h2>
                                @if ($companyAddress)
                                    <p class="company-meta">{{ $companyAddress }}</p>
                                @endif
                                @if ($companyPhone || $companyEmail)
                                    <p class="company-meta">
                                        {{ $companyPhone }}
                                        @if ($companyPhone && $companyEmail) | @endif
                                        {{ $companyEmail }}
                                    </p>
                                @endif
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width: 42%;" class="invoice-heading">
                    <h1>INVOICE</h1>
                    <p class="invoice-no">#INV-{{ $order->order_no }}</p>
                    <span class="status">{{ $status }}</span>
                </td>
            </tr>
        </table>

        <table class="meta-grid">
            <tr>
                <td>
                    <div class="label">Order Date</div>
                    <div class="value">{{ $order->order_date ? date('d M Y', strtotime($order->order_date)) : 'N/A' }}</div>
                </td>
                <td>
                    <div class="label">Payment Method</div>
                    <div class="value">{{ $order->paymentMethod->name ?? 'N/A' }}</div>
                </td>
                <td>
                    <div class="label">Generated</div>
                    <div class="value">{{ now()->format('d M Y, h:i A') }}</div>
                </td>
            </tr>
        </table>

        <table class="party-grid">
            <tr>
                <td>
                    <div class="label">Bill To</div>
                    <div class="party-name">{{ $order->customer->name ?? 'Customer' }}</div>
                    <p class="muted">{{ $order->customer->phone ?? 'N/A' }}</p>
                    @if (! empty($order->customer?->email))
                        <p class="muted">{{ $order->customer->email }}</p>
                    @endif
                    <p class="muted">{{ $order->customer->address ?? 'N/A' }}</p>
                </td>
                <td>
                    <div class="label">Delivery</div>
                    <p><strong>Shipping:</strong> {{ $order->shippingMethod->name ?? 'N/A' }}</p>
                    @if ($order->consignment_id)
                        <p><strong>Consignment:</strong> {{ $order->consignment_id }}</p>
                    @endif
                    @if ($order->tracking_code)
                        <p><strong>Tracking:</strong> {{ $order->tracking_code }}</p>
                    @endif
                    @if (! $order->consignment_id && ! $order->tracking_code)
                        <p class="muted">Courier details are not available yet.</p>
                    @endif
                </td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th style="width: 7%;">SL</th>
                    <th style="width: 43%; text-align: left;">Product</th>
                    <th style="width: 12%;" class="text-center">Qty</th>
                    <th style="width: 19%;" class="text-right">Rate</th>
                    <th style="width: 19%;" class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($order->orderItems as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            <div class="product-name">{{ $item->product->name ?? 'Product' }}</div>
                            @if (! empty($item->variation?->variation_name))
                                <div class="variation">{{ $item->variation->variation_name }}</div>
                            @endif
                        </td>
                        <td class="text-center">{{ (int) ($item->qty ?? 0) }}</td>
                        <td class="text-right">{{ $money($item->sell_price ?? 0) }}</td>
                        <td class="text-right">{{ $money($item->total_amount ?? 0) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center muted">No order items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <table class="summary-grid">
            <tr>
                <td class="note-cell">
                    <div class="note-box">
                        <div class="label">Note</div>
                        <p class="muted">{{ $order->order_note ?: 'Thank you for shopping with us. Please keep this invoice for your records.' }}</p>
                    </div>

                    @if ($order->payments->isNotEmpty())
                        <table class="payment-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Note</th>
                                    <th class="text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->payments as $payment)
                                    <tr>
                                        <td>{{ $payment->date ? date('d M Y', strtotime($payment->date)) : 'N/A' }}</td>
                                        <td>{{ $payment->note ?: 'Payment received' }}</td>
                                        <td class="text-right">{{ $money($payment->amount ?? 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </td>
                <td class="summary-cell">
                    <table class="summary">
                        <tr>
                            <td>Subtotal</td>
                            <td class="text-right">{{ $money($subtotal) }}</td>
                        </tr>
                        @if ($discount > 0)
                            <tr>
                                <td>Discount</td>
                                <td class="text-right">-{{ $money($discount) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td>Shipping</td>
                            <td class="text-right">{{ $money($shipping) }}</td>
                        </tr>
                        <tr class="total">
                            <td>Total</td>
                            <td class="text-right">{{ $money($total) }}</td>
                        </tr>
                        <tr>
                            <td>Paid</td>
                            <td class="text-right">{{ $money($paidAmount) }}</td>
                        </tr>
                        <tr class="due">
                            <td>Due</td>
                            <td class="text-right">{{ $money($due) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="footer">
            <table class="footer-grid">
                <tr>
                    <td><div class="signature-line">Customer Signature</div></td>
                    <td><div class="signature-line signature-right">Authorized Signature</div></td>
                </tr>
            </table>
            <div class="footer-note">
                This invoice was generated electronically for order #{{ $order->order_no }}.
            </div>
        </div>
    </div>
</body>
</html>
