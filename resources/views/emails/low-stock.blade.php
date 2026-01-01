<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Low Stock Alert</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #d97706; border-bottom: 2px solid #d97706; padding-bottom: 10px;">
            ⚠️ Low Stock Alert
        </h2>

        <p>Hello Admin,</p>

        <p>This is an automated notification to inform you that the following product is running low on stock:</p>

        <div style="background: #fef3c7; border-left: 4px solid #d97706; padding: 15px; margin: 20px 0;">
            <h3 style="margin-top: 0; color: #92400e;">{{ $product->name }}</h3>
            <p style="margin: 5px 0;"><strong>Current Stock:</strong> <span style="color: #dc2626; font-weight: bold;">{{ $product->stock_quantity }}</span> units</p>
            <p style="margin: 5px 0;"><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
            @if($product->description)
            <p style="margin: 5px 0;"><strong>Description:</strong> {{ $product->description }}</p>
            @endif
        </div>

        <p><strong>Action Required:</strong> Please restock this product to avoid running out of inventory.</p>

        <p style="color: #666; font-size: 12px; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
            This is an automated message from TrustFactory E-commerce System.<br>
            Generated on: {{ now()->format('F j, Y g:i A') }}
        </p>
    </div>
</body>
</html>
