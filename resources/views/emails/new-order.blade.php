<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Order — Sobek</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Arial', sans-serif;
            background: #F0F0EC;
            padding: 40px 20px;
            color: #1A1A2E;
        }

        .wrapper {
            max-width: 620px;
            margin: 0 auto;
        }

        /* ===== Header ===== */
        .header {
            background: #1A1A2E;
            border-radius: 16px 16px 0 0;
            padding: 36px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header-gold-line {
            height: 3px;
            background: linear-gradient(90deg, transparent, #C9A96E 30%, #f5dfa8 50%, #C9A96E 70%, transparent);
            border-radius: 16px 16px 0 0;
        }

        .header-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.04;
            background-image: repeating-linear-gradient(45deg, #C9A96E 0, #C9A96E 1px, transparent 0, transparent 50%);
            background-size: 18px 18px;
        }

        .header-content { position: relative; z-index: 1; }

        .brand-name {
            font-size: 28px;
            font-weight: 900;
            color: #C9A96E;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .header-sub {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            letter-spacing: 0.3em;
        }

        /* ===== Alert Banner ===== */
        .alert-banner {
            background: linear-gradient(135deg, #C9A96E, #f5dfa8);
            padding: 18px 40px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-icon {
            width: 40px;
            height: 40px;
            background: rgba(26,26,46,0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .alert-title {
            font-size: 18px;
            font-weight: 900;
            color: #1A1A2E;
            letter-spacing: 0.05em;
        }

        .alert-sub {
            font-size: 12px;
            color: rgba(26,26,46,0.6);
            margin-top: 2px;
        }

        /* ===== Body ===== */
        .body {
            background: #ffffff;
            padding: 36px 40px;
        }

        /* ===== Section ===== */
        .section { margin-bottom: 28px; }

        .section-title {
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.3em;
            color: #C9A96E;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, #C9A96E30, transparent);
        }

        /* ===== Info Grid ===== */
        .info-grid {
            border: 1.5px solid #f0f0f0;
            border-radius: 12px;
            overflow: hidden;
        }

        .info-row {
            display: flex;
            border-bottom: 1px solid #f5f5f5;
        }

        .info-row:last-child { border-bottom: none; }
        .info-row:nth-child(even) { background: #fafafa; }

        .info-label {
            width: 40%;
            padding: 12px 16px;
            font-size: 12px;
            font-weight: 700;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .info-value {
            flex: 1;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #1A1A2E;
        }

        /* ===== Status Badge ===== */
        .badge-new {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        /* ===== Items Table ===== */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            border: 1.5px solid #f0f0f0;
        }

        .items-table thead tr {
            background: #1A1A2E;
        }

        .items-table thead th {
            padding: 11px 14px;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: #C9A96E;
            text-align: left;
        }

        .items-table tbody tr { border-bottom: 1px solid #f5f5f5; }
        .items-table tbody tr:nth-child(even) { background: #fafafa; }
        .items-table tbody tr:last-child { border-bottom: none; }

        .items-table tbody td {
            padding: 11px 14px;
            font-size: 13px;
            color: #374151;
        }

        .total-row {
            background: #f9f5ef !important;
            border-top: 2px solid #C9A96E30 !important;
        }

        .total-row td {
            font-weight: 900 !important;
            color: #1A1A2E !important;
        }

        .total-amount { color: #C9A96E !important; font-size: 15px !important; }

        /* ===== Tractor Row ===== */
        .tractor-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-bottom: 1px solid #f5f5f5;
            border: 1.5px solid #f0f0f0;
            border-radius: 12px;
            margin-bottom: 8px;
            background: #fafafa;
        }

        .tractor-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #1A1A2E;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .tractor-name {
            font-size: 14px;
            font-weight: 800;
            color: #1A1A2E;
        }

        .tractor-msg {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 2px;
        }

        /* ===== Divider ===== */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #C9A96E40, transparent);
            margin: 28px 0;
        }

        /* ===== Footer ===== */
        .footer {
            background: #1A1A2E;
            border-radius: 0 0 16px 16px;
            padding: 24px 40px;
            text-align: center;
        }

        .footer-gold-line {
            height: 2px;
            background: linear-gradient(90deg, transparent, #C9A96E 30%, #f5dfa8 50%, #C9A96E 70%, transparent);
            margin-bottom: 20px;
        }

        .footer-text {
            font-size: 11px;
            color: rgba(255,255,255,0.3);
            line-height: 1.8;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .footer-brand {
            color: #C9A96E;
            font-weight: 900;
        }
    </style>
</head>
<body>
<div class="wrapper">

    {{-- Header --}}
    <div class="header-gold-line"></div>
    <div class="header">
        <div class="header-pattern"></div>
        <div class="header-content">
            <div class="brand-name">SOBEK</div>
            <div class="header-sub">Agriculture Machinery — Order Notification</div>
        </div>
    </div>

    {{-- Alert Banner --}}
    <div class="alert-banner">
        <div class="alert-icon">🛒</div>
        <div>
            <div class="alert-title">New Order Received!</div>
            <div class="alert-sub">Submitted on {{ $order->created_at->format('d M Y — h:i A') }}</div>
        </div>
    </div>

    {{-- Body --}}
    <div class="body">

        {{-- Order Details --}}
        <div class="section">
            <div class="section-title">Order Details</div>
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Order No.</div>
                    <div class="info-value">#{{ $order->order_number }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Type</div>
                    <div class="info-value">{{ ucfirst(str_replace('_', ' ', $order->type)) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="badge-new">{{ ucfirst($order->status) }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Date</div>
                    <div class="info-value">{{ $order->created_at->format('d M Y — h:i A') }}</div>
                </div>
            </div>
        </div>

        <div class="divider"></div>

        {{-- Customer Info --}}
        <div class="section">
            <div class="section-title">Customer Info</div>
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Name</div>
                    <div class="info-value">{{ $order->customer_name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Phone</div>
                    <div class="info-value">{{ $order->customer_phone }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $order->customer_email ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Country</div>
                    <div class="info-value">{{ $order->customer_country ?? 'N/A' }}</div>
                </div>
                @if($order->notes)
                <div class="info-row">
                    <div class="info-label">Notes</div>
                    <div class="info-value">{{ $order->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Items --}}
        @if($order->items->isNotEmpty())
        <div class="divider"></div>
        <div class="section">
            <div class="section-title">Order Items</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Part No.</th>
                        <th>Qty</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->item_name }}</td>
                        <td style="color: #9ca3af;">{{ $item->part_number ?? '—' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td style="font-weight: 700;">${{ number_format($item->unit_price, 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="3" style="font-size:11px; text-transform:uppercase; letter-spacing:0.15em;">Total Amount</td>
                        <td class="total-amount">${{ number_format($order->total_price, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        {{-- Tractors --}}
        @if($order->tractorRequests->isNotEmpty())
        <div class="divider"></div>
        <div class="section">
            <div class="section-title">Requested Tractors</div>
            @foreach($order->tractorRequests as $req)
            <div class="tractor-row">
                <div class="tractor-icon">🚜</div>
                <div>
                    <div class="tractor-name">{{ $req->tractorModel->name ?? 'N/A' }}</div>
                    @if($req->message)
                    <div class="tractor-msg">{{ $req->message }}</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

    </div>

    {{-- Footer --}}
    <div class="footer">
        <div class="footer-gold-line"></div>
        <div class="footer-text">
            This email was sent automatically from<br>
            <span class="footer-brand">Sobek Agriculture Machinery</span><br>
            © {{ date('Y') }} Sobek. All rights reserved.
        </div>
    </div>

</div>
</body>
</html>
