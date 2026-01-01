<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daily Sales Report</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 700px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #2563eb; border-bottom: 2px solid #2563eb; padding-bottom: 10px;">
            📊 Daily Sales Report
        </h2>

        <p>Hello Admin,</p>

        <p>Here is your daily sales summary for <strong>{{ $date }}</strong>:</p>

        <div style="background: #dbeafe; border-left: 4px solid #2563eb; padding: 15px; margin: 20px 0;">
            <h3 style="margin-top: 0; color: #1e40af;">Summary</h3>
            <p style="margin: 5px 0;"><strong>Total Orders:</strong> {{ $orders->count() }}</p>
            <p style="margin: 5px 0;"><strong>Total Revenue:</strong> <span style="color: #059669; font-weight: bold; font-size: 18px;">${{ number_format($totalRevenue, 2) }}</span></p>
        </div>

        @if($orders->count() > 0)
            <h3 style="color: #374151; margin-top: 30px;">Order Details</h3>

            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background: #f3f4f6; border-bottom: 2px solid #d1d5db;">
                        <th style="padding: 10px; text-align: left;">Order #</th>
                        <th style="padding: 10px; text-align: left;">Customer</th>
                        <th style="padding: 10px; text-align: left;">Items</th>
                        <th style="padding: 10px; text-align: right;">Total</th>
                        <th style="padding: 10px; text-align: left;">Time</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 10px;">#{{ $order->id }}</td>
                        <td style="padding: 10px;">{{ $order->user->name }}</td>
                        <td style="padding: 10px;">{{ $order->items->count() }} item(s)</td>
                        <td style="padding: 10px; text-align: right; font-weight: bold;">${{ number_format($order->total, 2) }}</td>
                        <td style="padding: 10px;">{{ $order->created_at->format('g:i A') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <h3 style="color: #374151; margin-top: 30px;">Products Sold</h3>

            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background: #f3f4f6; border-bottom: 2px solid #d1d5db;">
                        <th style="padding: 10px; text-align: left;">Product</th>
                        <th style="padding: 10px; text-align: center;">Quantity Sold</th>
                        <th style="padding: 10px; text-align: right;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $productSales = [];
                        foreach($orders as $order) {
                            foreach($order->items as $item) {
                                $productName = $item->product->name;
                                if (!isset($productSales[$productName])) {
                                    $productSales[$productName] = [
                                        'quantity' => 0,
                                        'revenue' => 0
                                    ];
                                }
                                $productSales[$productName]['quantity'] += $item->quantity;
                                $productSales[$productName]['revenue'] += $item->quantity * $item->price;
                            }
                        }
                    @endphp

                    @foreach($productSales as $productName => $data)
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 10px;">{{ $productName }}</td>
                        <td style="padding: 10px; text-align: center;">{{ $data['quantity'] }}</td>
                        <td style="padding: 10px; text-align: right; font-weight: bold;">${{ number_format($data['revenue'], 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 30px; margin: 20px 0; text-align: center;">
                <p style="color: #6b7280; font-size: 16px;">No sales were recorded today.</p>
            </div>
        @endif

        <p style="color: #666; font-size: 12px; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
            This is an automated daily sales report from TrustFactory E-commerce System.<br>
            Generated on: {{ now()->format('F j, Y g:i A') }}
        </p>
    </div>
</body>
</html>
