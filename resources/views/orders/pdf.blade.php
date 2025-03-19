<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>PokéBay Receipt #{{ $order->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #5a67d8;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #5a67d8;
        }

        .order-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 15px;
            background-color: #f7f7f7;
            border-radius: 8px;
        }

        .order-id {
            font-size: 18px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th {
            background-color: #5a67d8;
            color: white;
            text-align: left;
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .summary {
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }

        .total-row {
            font-weight: bold;
            font-size: 18px;
            background-color: #f7f7f7;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">PokéBay</div>
            <div>Order Receipt</div>
        </div>

        <div class="order-info">
            <div>
                <div class="order-id">Order #{{ $order->id }}</div>
                <div>Date: {{ $order->created_at->format('d M Y, h:i A') }}</div>
            </div>
            <div>
                <div>Customer: {{ $order->user->name }}</div>
                <div>Email: {{ $order->user->email }}</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Pokémon</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->orderItems as $item)
                    <tr>
                        <td>
                            {{ $item->pokemon->name ?? 'Unknown Pokémon' }}
                            @if(isset($item->is_discounted) && $item->is_discounted)
                                <br><span style="color: #48bb78; font-size: 12px;">Discount Applied</span>
                            @endif
                        </td>
                        <td>${{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <table>
                <tr>
                    <td>Subtotal</td>
                    <td>${{ number_format($order->subtotal, 2) }}</td>
                </tr>
                @if(isset($order->discount) && $order->discount > 0)
                    <tr>
                        <td>
                            Discount
                            @if(isset($order->promotion_code) && $order->promotion_code)
                                ({{ $order->promotion_code }})
                            @endif
                        </td>
                        <td>-${{ number_format($order->discount, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td>Tax</td>
                    <td>${{ number_format($order->tax ?? 0, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td>Grand Total</td>
                    <td>${{ number_format($order->total_price, 2) }}</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>Thank you for your purchase from PokéBay!</p>
            <p>If you have any questions about your order, please contact our support team.</p>
            <p>&copy; {{ date('Y') }} PokéBay. All rights reserved.</p>
        </div>
    </div>
</body>

</html>