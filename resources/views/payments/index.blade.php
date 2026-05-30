<!DOCTYPE html>
<html>
<head>
    <title>Payments History</title>
</head>
<body>
    <h1>Payments History</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if($payments->isEmpty())
        <p>No payments found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Amount (USD)</th>
                    <th>Stripe Charge ID</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr>
                        <td>${{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->stripe_charge_id }}</td>
                        <td>{{ $payment->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('payments-create') }}">Make a Payments</a>
</body>
</html>
