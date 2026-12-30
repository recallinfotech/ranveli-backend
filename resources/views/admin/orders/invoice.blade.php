<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice - {{ $order->order_number }} - RANVELI CREATIONS</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            font-size: 12px;
            color: #1a1a1a;
            margin: 0;
            padding: 24px;
            background: #f5f5f5;
        }
        .invoice-card {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #dcdcdc;
            border-radius: 4px;
            padding: 36px 40px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #3f0001;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .brand-name {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 3px;
            color: #3f0001;
            font-family: 'Georgia', serif;
            margin: 0;
        }
        .brand-sub {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #C5A059;
            margin-top: 2px;
            font-weight: 600;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-title h2 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 1px;
            color: #3f0001;
            text-transform: uppercase;
        }
        .invoice-title p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #666;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e5e5;
        }
        .section-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            color: #8C827A;
            margin-bottom: 6px;
        }
        .company-name {
            font-size: 13px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 4px;
        }
        .gst-pill {
            display: inline-block;
            background: #FAF7F2;
            border: 1px solid #C5A059;
            color: #3f0001;
            padding: 2px 6px;
            font-family: monospace;
            font-weight: 700;
            font-size: 11px;
            border-radius: 3px;
            margin: 4px 0;
        }
        .address-text {
            color: #444;
            line-height: 1.5;
            font-size: 11px;
        }
        .meta-table {
            width: 100%;
            font-size: 11px;
            margin-top: 6px;
        }
        .meta-table td {
            padding: 3px 0;
        }
        .meta-table td:first-child {
            color: #666;
            width: 120px;
        }
        .meta-table td:last-child {
            font-weight: 600;
            color: #1a1a1a;
        }
        table.items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        table.items-table th {
            background: #FAF7F2;
            color: #3f0001;
            text-align: left;
            padding: 8px 10px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-top: 1px solid #e0e0e0;
            border-bottom: 1px solid #e0e0e0;
        }
        table.items-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
            vertical-align: middle;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
        }
        .words-box {
            max-width: 380px;
            font-size: 11px;
            background: #FAF7F2;
            padding: 12px 16px;
            border-radius: 4px;
            border-left: 3px solid #C5A059;
        }
        .words-box strong {
            display: block;
            margin-bottom: 3px;
            font-size: 10px;
            text-transform: uppercase;
            color: #666;
        }
        .totals-table {
            width: 300px;
            font-size: 11px;
        }
        .totals-table td {
            padding: 4px 0;
        }
        .totals-table td:last-child {
            text-align: right;
            font-weight: 600;
        }
        .grand-total-row {
            border-top: 2px solid #3f0001;
            font-size: 14px;
            font-weight: 800;
            color: #3f0001;
            padding-top: 8px !important;
        }
        .footer-sign {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 36px;
            padding-top: 24px;
            border-top: 1px solid #e5e5e5;
        }
        .terms {
            font-size: 10px;
            color: #777;
            max-width: 440px;
            line-height: 1.5;
        }
        .signature-box {
            text-align: right;
            font-size: 11px;
        }
        .signature-line {
            width: 180px;
            border-bottom: 1px solid #444;
            margin: 40px 0 6px auto;
        }
        .btn-bar {
            max-width: 800px;
            margin: 0 auto 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            background: #3f0001;
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-outline {
            background: #fff;
            color: #3f0001;
            border: 1px solid #3f0001;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .invoice-card { border: none; box-shadow: none; padding: 10px; max-width: 100%; }
            .btn-bar { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="btn-bar">
        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-outline">← Back to Order Console</a>
        <button onclick="window.print()" class="btn">🖨️ Print Tax Invoice (Ctrl + P)</button>
    </div>

    <div class="invoice-card">
        <!-- Header -->
        <div class="header">
            <div>
                <h1 class="brand-name">RANVELI</h1>
                <div class="brand-sub">Premium Indian Ethnic Wear</div>
            </div>
            <div class="invoice-title">
                <h2>Tax Invoice</h2>
                <p>Original for Recipient</p>
                <p style="font-family: monospace; font-weight: 700; margin-top: 4px; color: #3f0001;">INV-{{ str_replace('-', '', substr($order->order_number, 3)) }}</p>
            </div>
        </div>

        <!-- Supplier & Buyer Grid -->
        @php
            $sellerCompany = $settings['companyName'] ?? 'RANVELI CREATIONS PRIVATE LIMITED';
            $sellerBrand = $settings['brandName'] ?? 'RANVELI';
            $sellerGstin = $settings['gstNumber'] ?? '09AAQCR3415B1ZG';
            $sellerState = $settings['gstState'] ?? 'Uttar Pradesh';
            $sellerStateCode = $settings['gstStateCode'] ?? substr($sellerGstin, 0, 2);
            $sellerAddress = $settings['companyAddress'] ?? 'Ghaziabad, Uttar Pradesh - 201013';
            $sellerEmail = $settings['supportEmail'] ?? 'recallinfotech@gmail.com';
        @endphp
        <div class="grid-2">
            <!-- Supplier / Sold By -->
            <div>
                <div class="section-label">Sold By / Seller Details</div>
                <div class="company-name">{{ $sellerCompany }}</div>
                <div>GSTIN: <span class="gst-pill">{{ $sellerGstin }}</span></div>
                <div class="address-text" style="margin-top: 4px;">
                    {{ $sellerAddress }}<br>
                    State: {{ $sellerState }} (State Code: {{ $sellerStateCode }})<br>
                    Email: {{ $sellerEmail }}
                </div>
            </div>

            <!-- Buyer / Bill To -->
            <div>
                <div class="section-label">Billing & Shipping Details</div>
                <div class="company-name">{{ $order->customer_name }}</div>
                <div class="address-text">
                    {{ $order->shipping_address['addressLine1'] ?? '' }}
                    @if(!empty($order->shipping_address['addressLine2']))
                        , {{ $order->shipping_address['addressLine2'] }}
                    @endif
                    <br>
                    {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? 'Uttar Pradesh' }} - {{ $order->shipping_address['pincode'] ?? '' }}<br>
                    <strong>Contact:</strong> {{ $order->customer_mobile }} | {{ $order->customer_email }}
                </div>

                <table class="meta-table">
                    <tr>
                        <td>Order No:</td>
                        <td>{{ $order->order_number }}</td>
                    </tr>
                    <tr>
                        <td>Invoice Date:</td>
                        <td>{{ $order->created_at ? $order->created_at->format('d M Y') : date('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td>Payment Mode:</td>
                        <td>{{ $order->payment_method }} ({{ $order->payment_status }})</td>
                    </tr>
                    <tr>
                        <td>Courier / AWB:</td>
                        <td>{{ $order->courier_name ?? 'Blue Dart' }} &bull; {{ $order->tracking_number ?? 'AWB-Pending' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Itemized Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 30px;">#</th>
                    <th>Description of Goods</th>
                    <th class="text-center" style="width: 80px;">HSN/SAC</th>
                    <th class="text-center" style="width: 50px;">Qty</th>
                    <th class="text-right" style="width: 90px;">Rate (₹)</th>
                    <th class="text-right" style="width: 80px;">GST</th>
                    <th class="text-right" style="width: 100px;">Total (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $idx => $item)
                    @php
                        $hsn = $item->hsn_code ?: ($item->product?->hsn_code ?: '6204');
                        $rate = (float)($item->gst_rate ?? $item->product?->gst_rate ?? 5);
                        $incl = (bool)($item->tax_included ?? $item->product?->tax_included ?? true);
                    @endphp
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>
                            <strong>{{ $item->product_name }}</strong>
                            <div style="font-size: 10px; color: #666;">Size: {{ $item->size }} | Color: {{ $item->color }}</div>
                        </td>
                        <td class="text-center" style="font-family: monospace;">{{ $hsn }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-right" style="font-size: 10px; color: #555;">
                            {{ $rate }}%
                            <div style="font-size: 9px; color: #888;">({{ $incl ? 'Incl.' : 'Excl.' }})</div>
                        </td>
                        <td class="text-right" style="font-weight: 600;">{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals & In Words -->
        <div class="summary-container">
            <div class="words-box">
                <strong>Tax & Delivery Summary:</strong>
                <div>This is a computer-generated GST Tax Invoice under GSTIN <strong>{{ $sellerGstin }}</strong>. Item-level GST rates and inclusive/exclusive tax adjustments are reflected in the total below.</div>
                <div style="margin-top: 6px; font-weight: 600; color: #3f0001;">
                    Place of Supply: {{ $order->shipping_address['state'] ?? $sellerState }}
                </div>
            </div>

            <table class="totals-table">
                <tr>
                    <td>Subtotal (Gross):</td>
                    <td>₹{{ number_format($order->subtotal, 2) }}</td>
                </tr>
                @if($order->discount_amount > 0)
                <tr>
                    <td style="color: #15803d;">Coupon Discount:</td>
                    <td style="color: #15803d;">-₹{{ number_format($order->discount_amount, 2) }}</td>
                </tr>
                @endif
                <tr>
                    <td>Shipping & Handling:</td>
                    <td>{{ $order->shipping_fee > 0 ? '₹' . number_format($order->shipping_fee, 2) : 'Free' }}</td>
                </tr>
                @php
                    $buyerState = trim(strtolower($order->shipping_address['state'] ?? ''));
                    $isSameState = empty($buyerState) || $buyerState === strtolower($sellerState);
                    $cgst = $isSameState ? round($order->tax_amount / 2, 2) : 0;
                    $sgst = $isSameState ? round($order->tax_amount / 2, 2) : 0;
                    $igst = !$isSameState ? round($order->tax_amount, 2) : 0;
                @endphp
                @if($isSameState)
                <tr>
                    <td>CGST:</td>
                    <td>₹{{ number_format($cgst, 2) }}</td>
                </tr>
                <tr>
                    <td>SGST:</td>
                    <td>₹{{ number_format($sgst, 2) }}</td>
                </tr>
                @else
                <tr>
                    <td>IGST:</td>
                    <td>₹{{ number_format($igst, 2) }}</td>
                </tr>
                @endif
                <tr class="grand-total-row">
                    <td>Grand Total:</td>
                    <td>₹{{ number_format($order->total_amount, 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer & Signatory -->
        <div class="footer-sign">
            <div class="terms">
                <strong>Terms & Conditions:</strong><br>
                1. Goods once sold are eligible for replacement or return within 7 days in accordance with the RANVELI return policy.<br>
                2. Handcrafted pure silk and artisanal garments must be dry cleaned only.<br>
                3. Subject to Ghaziabad jurisdiction.
            </div>
            <div class="signature-box">
                <div>For <strong>RANVELI CREATIONS PRIVATE LIMITED</strong></div>
                <div class="signature-line"></div>
                <div style="font-weight: 600; color: #3f0001;">Authorized Signatory</div>
            </div>
        </div>
    </div>

</body>
</html>

