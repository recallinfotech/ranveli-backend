<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Status Update #{{ $order->order_number }}</title>
    <style>
        body { margin: 0; padding: 0; background-color: #FAF7F2; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #2A2523; line-height: 1.6; }
        .wrapper { width: 100%; max-width: 640px; margin: 30px auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #EBE5DC; box-shadow: 0 4px 16px rgba(0,0,0,0.04); }
        .header { background-color: #3f0001; color: #FAF7F2; text-align: center; padding: 32px 24px 24px; }
        .brand-title { font-size: 24px; letter-spacing: 4px; font-weight: 700; margin: 0; font-family: 'Georgia', serif; }
        .brand-tag { font-size: 11px; text-transform: uppercase; letter-spacing: 2px; color: #C5A059; margin-top: 4px; }
        .hero { background: linear-gradient(180deg, #FDFBF7 0%, #FFFFFF 100%); padding: 30px 30px 20px; border-bottom: 1px solid #F0ECE4; text-align: center; }
        .status-pill { display: inline-block; background-color: #3f0001; color: #E8D5B5; padding: 7px 20px; border-radius: 20px; font-size: 13px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; margin-bottom: 14px; }
        .hero h2 { margin: 0 0 8px; font-size: 22px; font-family: 'Georgia', serif; color: #1E1B19; }
        .hero p { margin: 0; font-size: 13px; color: #6E6864; }
        .content { padding: 24px 30px; }
        .tracking-card { background: linear-gradient(135deg, #FAF7F2 0%, #F5EFE6 100%); border: 1px solid #E5DCCE; border-radius: 10px; padding: 20px 24px; margin-bottom: 24px; }
        .tracking-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #8A6424; font-weight: 600; }
        .value { font-size: 14px; font-weight: 700; color: #1E1B19; }
        .note-box { background-color: #FFF9F2; border-left: 4px solid #C5A059; padding: 12px 16px; margin: 18px 0; font-size: 12px; color: #5C4B37; border-radius: 0 6px 6px 0; }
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
            <div class="status-pill">{{ $order->order_status }}</div>
            <h2>Order Status Update</h2>
            <p>Dear {{ $order->customer_name }}, here is the latest fulfillment update for your order <strong>#{{ $order->order_number }}</strong>.</p>
        </div>

        <div class="content">
            <div class="tracking-card">
                <table style="width: 100%; font-size: 13px;">
                    <tr>
                        <td style="padding: 6px 0; color: #8C827A; text-transform: uppercase; font-size: 11px;">Current Status</td>
                        <td style="padding: 6px 0; text-align: right; font-weight: 700; color: #3f0001;">{{ $order->order_status }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #8C827A; text-transform: uppercase; font-size: 11px;">Courier Partner</td>
                        <td style="padding: 6px 0; text-align: right; font-weight: 600;">{{ $order->courier_name ?? 'Blue Dart Express' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #8C827A; text-transform: uppercase; font-size: 11px;">Air Waybill / Tracking #</td>
                        <td style="padding: 6px 0; text-align: right; font-family: monospace; font-weight: 700; color: #1E1B19;">{{ $order->tracking_number ?? 'In Progress' }}</td>
                    </tr>
                    @if($order->estimated_delivery)
                    <tr>
                        <td style="padding: 6px 0; color: #8C827A; text-transform: uppercase; font-size: 11px;">Expected Delivery</td>
                        <td style="padding: 6px 0; text-align: right; font-weight: 600; color: #15803d;">{{ $order->estimated_delivery ? \Carbon\Carbon::parse($order->estimated_delivery)->format('D, d M Y') : 'Soon' }}</td>
                    </tr>
                    @endif
                </table>
            </div>

            @if(!empty($note))
                <div class="note-box">
                    <strong>Order Note:</strong> {{ $note }}
                </div>
            @endif

            <div style="font-size: 12px; color: #6E6864; margin-bottom: 20px;">
                <p><strong>Package contents:</strong> {{ $order->items->count() }} item(s) totalling ₹{{ number_format($order->total_amount, 2) }}</p>
                <ul style="padding-left: 18px; margin: 6px 0;">
                    @foreach($order->items as $item)
                        <li>{{ $item->product_name }} &times; {{ $item->quantity }} ({{ $item->size }}, {{ $item->color }})</li>
                    @endforeach
                </ul>
            </div>

            <div style="text-align: center;">
                <a href="{{ config('app.url') }}/order-tracking?id={{ $order->order_number }}" class="cta-btn">View Live Tracking</a>
                <p style="font-size: 11px; color: #8C827A; margin-top: 10px;">Questions about your delivery? Contact our customer care at recallinfotech@gmail.com</p>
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

