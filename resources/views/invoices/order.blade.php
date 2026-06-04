<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.6; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; }
        .header { display: flex; justify-content: space-between; margin-bottom: 40px; border-bottom: 2px solid #ea580c; padding-bottom: 20px; }
        .title { color: #ea580c; font-size: 28px; font-weight: bold; }
        .info-table { width: 100%; text-align: left; border-collapse: collapse; margin-top: 20px; }
        .info-table th { background: #f9f9f9; padding: 10px; border-bottom: 1px solid #eee; }
        .info-table td { padding: 10px; border-bottom: 1px solid #eee; }
        .total-section { margin-top: 30px; text-align: right; }
        .total-amount { font-size: 20px; font-weight: bold; color: #ea580c; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #999; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table style="width: 100%">
            <tr>
                <td>
                    <div class="title">{{ $settings->site_name }}</div>
                    <div>{{ $settings->address }}</div>
                    <div>{{ $settings->contact_phone }}</div>
                </td>
                <td style="text-align: right">
                    <div style="font-size: 20px; font-weight: bold;">INVOICE</div>
                    <div>Order #{{ $order->id }}</div>
                    <div>Date: {{ $order->created_at->format('M d, Y H:i') }}</div>
                    <div>Table: {{ $order->table?->name ?? 'N/A' }}</div>
                </td>
            </tr>
        </table>

        <table class="info-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align: center">Qty</th>
                    <th style="text-align: right">Price</th>
                    <th style="text-align: right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->menuItem->name }}</td>
                        <td style="text-align: center">{{ $item->quantity }}</td>
                        <td style="text-align: right">{{ number_format($item->price) }}</td>
                        <td style="text-align: right">{{ number_format($item->price * $item->quantity) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            <div>Subtotal: {{ $settings->currency }} {{ number_format($order->total_price) }}</div>
            <div class="total-amount">Total: {{ $settings->currency }} {{ number_format($order->total_price) }}</div>
        </div>

        <div class="footer">
            Thank you for dining with us! <br>
            {{ $settings->site_description }}
        </div>
    </div>
</body>
</html>
