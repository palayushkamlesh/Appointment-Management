<!DOCTYPE html>
<html>
<head>
    <title>Make a Payments</title>
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
    <h1>Make a Payment</h1>

    <form action="{{ route('payments-store') }}" method="POST" id="payments-form">
        @csrf
        <label for="amount">Amount (USD):</label>
        <input type="number" name="amount" required>

        <div id="card-element"></div>
        <button type="submit" name="submit">Pay</button>
    </form>

    <script>
        var stripe = Stripe('{{ config('services.stripe.key') }}');
        var elements = stripe.elements();
        var card = elements.create('card');
        card.mount('#card-element');

        var form = document.getElementById('payments-form');
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            stripe.createToken(card).then(function(result) {
                if (result.error) {
                    // Handle error
                } else {
                    var form = document.getElementById('payments-form');
                    var hiddenInput = document.createElement('input');
                    hiddenInput.setAttribute('type', 'hidden');
                    hiddenInput.setAttribute('name', 'stripeToken');
                    hiddenInput.setAttribute('value', result.token.id);
                    form.appendChild(hiddenInput);
                    form.submit();
                }
            });
        });
    </script>
</body>
</html>
