<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation #{{ $order->order_number }}</title>
    <style>
        body { margin: 0; padding: 0; background-color: #FAF7F2; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #2A2523; line-height: 1.6; }
        .wrapper { width: 100%; max-width: 640px; margin: 30px auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #EBE5DC; box-shadow: 0 4px 16px rgba(0,0,0,0.04); }
        .header { background-color: #3f0001; color: #FAF7F2; text-align: center; padding: 36px 24px 28px; }
        .brand-title { font-size: 26px; letter-spacing: 4px; font-weight: 700; margin: 0; font-family: 'Georgia', serif; }
        .brand-tag { font-size: 11px; text-transform: uppercase; letter-spacing: 2.5px; color: #C5A059; margin-top: 6px; }
        .hero { background: linear-gradient(180deg, #FDFBF7 0%, #FFFFFF 100%); padding: 32px 30px 20px; border-bottom: 1px solid #F0ECE4; text-align: center; }
        .badge { display: inline-block; background-color: #F6EFE6; color: #8A6424; padding: 5px 14px; border-radius: 20px; font-size: 11px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 12px; }
        .hero h2 { margin: 0 0 8px; font-size: 22px; font-family: 'Georgia', serif; color: #1E1B19; }
        .hero p { margin: 0; font-size: 13px; color: #6E6864; }
        .content { padding: 24px 30px; }
        .meta-box { background-color: #FDFBF7; border: 1px solid #EBE5DC; border-radius: 8px; padding: 16px 20px; margin-bottom: 24px; }
        .meta-grid { display: table; width: 100%; }
        .meta-col { display: table-cell; width: 50%; font-size: 12px; vertical-align: top; }
        .meta-label { color: #8C827A; text-transform: uppercase; font-size: 10px; letter-spacing: 0.8px; margin-bottom: 4px; }
        .meta-value { color: #1E1B19; font-weight: 600; font-size: 13px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 13px; }
        .items-table th { text-align: left; padding: 10px 8px; border-bottom: 2px solid #EBE5DC; font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; color: #8C827A; }
        .items-table td { padding: 14px 8px; border-bottom: 1px solid #F0ECE4; vertical-align: middle; }
        .item-name { font-weight: 600; color: #1E1B19; margin-bottom: 3px; }
        .item-meta { font-size: 11px; color: #8C827A; }
        .total-box { margin-left: auto; width: 100%; max-width: 280px; font-size: 13px; }
        .total-row { display: flex; justify-content: space-between; padding: 5px 0; color: #6E6864; }
        .total-row.grand { border-top: 2px solid #3f0001; margin-top: 8px; padding-top: 10px; font-weight: 700; color: #3f0001; font-size: 16px; }
        .address-box { background-color: #FAF7F2; border-radius: 8px; padding: 16px 20px; font-size: 12px; margin-bottom: 24px; }
        .cta-btn { display: inline-block; background-color: #3f0001; color: #E8D5B5 !important; text-decoration: none; padding: 14px 32px; border-radius: 6px; font-size: 12px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; margin: 16px 0 8px; }
        .footer { background-color: #24201E; color: #A89F97; padding: 30px 24px; font-size: 11px; text-align: center; line-height: 1.8; }
        .footer-company { color: #FAF7F2; font-weight: 600; font-size: 12px; margin-bottom: 4px; }
        .footer-gst { color: #C5A059; font-weight: 600; letter-spacing: 1px; font-family: monospace; font-size: 12px; }
        .footer-addr { color: #8C827A; margin-top: 6px; max-width: 520px; margin-left: auto; margin-right: auto; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1 class="brand-title">RANVELI</h1>
            <div class="brand-tag">Premium Indian Ethnic Wear</div>
        </div>

        <div class="hero">
            <div class="badge">Order Confirmed</div>
            <h2>Namaste {{ $order->customer_name }},</h2>
            <p>Thank you for choosing RANVELI. Your bespoke order has been confirmed and our master craftspeople are preparing your heirloom ensembles with utmost care.</p>
        </div>

        <div class="content">
            <div class="meta-box">
                <div class="meta-grid">
                    <div class="meta-col">
                        <div class="meta-label">Order Number</div>
                        <div class="meta-value" style="font-family: monospace; color: #3f0001;">{{ $order->order_number }}</div>
                        <div class="meta-label" style="margin-top: 10px;">Order Date</div>
                        <div class="meta-value">{{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : date('d M Y') }}</div>
                    </div>
                    <div class="meta-col">
                        <div class="meta-label">Payment Method</div>
                        <div class="meta-value">{{ $order->payment_method }} ({{ $order->payment_status }})</div>
                        <div class="meta-label" style="margin-top: 10px;">Courier & Tracking</div>
                        <div class="meta-value">{{ $order->courier_name ?? 'Blue Dart Express' }} &bull; <span style="font-family: monospace;">{{ $order->tracking_number ?? 'In Allocation' }}</span></div>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Ensemble</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Rate</th>
                        <th style="text-align: right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="item-name">{{ $item->product_name }}</div>
                                <div class="item-meta">Size: {{ $item->size }} | Color: {{ $item->color }}</div>
                            </td>
                            <td style="text-align: center;">{{ $item->quantity }}</td>
                            <td style="text-align: right;">₹{{ number_format($item->unit_price, 2) }}</td>
                            <td style="text-align: right; font-weight: 600;">₹{{ number_format($item->total_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Totals -->
            <table style="width: 100%; margin-bottom: 24px;">
                <tr>
                    <td></td>
                    <td style="width: 260px;">
                        <table style="width: 100%; font-size: 12px; color: #4A4543;">
                            <tr>
                                <td style="padding: 3px 0;">Subtotal</td>
                                <td style="text-align: right; font-weight: 600;">₹{{ number_format($order->subtotal, 2) }}</td>
                            </tr>
                            @if($order->discount_amount > 0)
                                <tr>
                                    <td style="padding: 3px 0; color: #15803d;">Coupon Discount ({{ $order->coupon_code }})</td>
                                    <td style="text-align: right; color: #15803d; font-weight: 600;">-₹{{ number_format($order->discount_amount, 2) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td style="padding: 3px 0;">White-Glove Shipping</td>
                                <td style="text-align: right; font-weight: 600;">{{ $order->shipping_fee > 0 ? '₹' . number_format($order->shipping_fee, 2) : 'Complimentary' }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 3px 0;">GST (Included 5%)</td>
                                <td style="text-align: right; font-weight: 600;">₹{{ number_format($order->tax_amount, 2) }}</td>
                            </tr>
                            <tr style="border-top: 2px solid #3f0001; font-size: 15px; font-weight: 700; color: #3f0001;">
                                <td style="padding: 8px 0;">Total Amount</td>
                                <td style="text-align: right; padding: 8px 0;">₹{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <!-- Shipping Address -->
            <div class="address-box">
                <div style="font-weight: 700; color: #3f0001; margin-bottom: 4px; text-transform: uppercase; font-size: 11px; letter-spacing: 1px;">Delivery Destination</div>
                <div style="font-weight: 600; color: #1E1B19;">{{ $order->customer_name }}</div>
                <div>{{ $order->shipping_address['addressLine1'] ?? '' }}</div>
                @if(!empty($order->shipping_address['addressLine2']))
                    <div>{{ $order->shipping_address['addressLine2'] }}</div>
                @endif
                <div>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} - {{ $order->shipping_address['pincode'] ?? '' }}</div>
                <div style="margin-top: 4px; color: #6E6864;">Phone: {{ $order->customer_mobile }}</div>
            </div>

            <div style="text-align: center;">
                <a href="{{ config('app.url') }}/order-tracking?id={{ $order->order_number }}" class="cta-btn">Track Live Shipment</a>
                <p style="font-size: 11px; color: #8C827A; margin-top: 10px;">For customer support or queries, reach us at recallinfotech@gmail.com</p>
            </div>
        </div>

        <div class="footer">
            <div class="footer-company">RANVELI CREATIONS PRIVATE LIMITED</div>
            <div>GSTIN: <span class="footer-gst">09AAQCR3415B1ZG</span></div>
            <div class="footer-addr">
                Floor No.: GROUND FLOOR Building No./Flat No.: KH NO 1624 Road/Street: R. K PURAM Nearby Landmark: NEAR SHANAI FARM HOUSE Locality/Sub Locality: Govindpuram City/Town/Village: Ghaziabad District: Ghaziabad State: Uttar Pradesh PIN Code: 201013
            </div>
            <div style="margin-top: 14px; font-size: 10px; color: #6E6864;">
                &copy; {{ date('Y') }} RANVELI CREATIONS PRIVATE LIMITED. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>

