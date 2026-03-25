<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #14213d; }
        .heading { margin-bottom: 18px; }
        .grid { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .grid th, .grid td { border: 1px solid #d9e2ef; padding: 8px; text-align: left; }
        .muted { color: #5b7088; }
    </style>
</head>
<body>
    <div class="heading">
        <h1>Rental Contract {{ $contract->contract_number }}</h1>
        <p class="muted">{{ $contract->agency->name }} | {{ $contract->agency->city }}</p>
    </div>

    <table class="grid">
        <tr>
            <th>Client</th>
            <td>{{ $contract->client->full_name }}</td>
            <th>Vehicle</th>
            <td>{{ $contract->vehicle->brand }} {{ $contract->vehicle->model }} ({{ $contract->vehicle->plate_number }})</td>
        </tr>
        <tr>
            <th>Start</th>
            <td>{{ $contract->start_datetime }}</td>
            <th>End</th>
            <td>{{ $contract->end_datetime }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ $contract->status }}</td>
            <th>Deposit</th>
            <td>{{ $contract->deposit }}</td>
        </tr>
    </table>

    <table class="grid">
        <tr><th>Subtotal</th><td>{{ $contract->subtotal }}</td></tr>
        <tr><th>Tax</th><td>{{ $contract->tax }}</td></tr>
        <tr><th>Extra Fees</th><td>{{ $contract->extra_fees }}</td></tr>
        <tr><th>Total</th><td>{{ $contract->total }}</td></tr>
        <tr><th>Outstanding Balance</th><td>{{ $contract->outstanding_balance }}</td></tr>
    </table>

    <h3>Terms</h3>
    <p>{{ $contract->terms ?? 'Standard agency terms and conditions apply.' }}</p>
</body>
</html>
