<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            padding: 20px;
        }

        .invoice-box {
            max-width: 600px;
            margin: auto;
            border: 1px solid #ddd;
            padding: 20px;
        }

        h1 {
            margin: 0;
        }

        .top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        .right {
            text-align: right;
        }
    </style>
</head>
<body>

<div class="invoice-box">

    <div class="top">
        <div>
            <h1>{{ $title }}</h1>
        </div>
        <div>
            <strong>Date:</strong> {{ $date }}
        </div>
    </div>

    @php $grandTotal = 0; @endphp

    <table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->name }}</td>
            <td>{{ $order->email }}</td>
            <td class="right">{{ number_format($order->amount, 2) }}Tk</td>
        </tr>
    </tbody>
</table>

<h3 style="text-align:right; margin-top:15px;">
    Total:{{ number_format($order->amount, 2) }}TK
</h3>

</div>

</body>
</html>
