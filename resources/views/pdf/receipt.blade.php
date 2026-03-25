<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #14213d; }
        .grid { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .grid th, .grid td { border: 1px solid #d9e2ef; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h1>Payment Receipt #{{ $payment->id }}</h1>
    <table class="grid">
        <tr><th>Client</th><td>{{ $payment->client->full_name }}</td></tr>
        <tr><th>Amount</th><td>{{ $payment->amount }}</td></tr>
        <tr><th>Method</th><td>{{ $payment->payment_method }}</td></tr>
        <tr><th>Date</th><td>{{ $payment->payment_date }}</td></tr>
        <tr><th>Status</th><td>{{ $payment->status }}</td></tr>
        <tr><th>Reference</th><td>{{ $payment->reference }}</td></tr>
    </table>
</body>
</html>
