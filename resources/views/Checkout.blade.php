<div>
    <!-- Do what you can, with what you have, where you are. - Theodore Roosevelt -->
    <H1>Checkout Page</H1>
    <div id="transactionDetails">
        <p>Loading transaction details...</p>
    </div>
    <button onclick="processPayment()">Pay Now</button>
</div>

<script>
    const transaction_id = "{{ $transaction_id }}";
    fetch(`/api/transactions/${transaction_id}`)
        .then(response => response.json())
        .then(result => {
            console.log('Transaction Details:', result);
            console.log('Transaction Details1:', result.data.transaction_id);
            data = result.data;
            document.getElementById('transactionDetails').innerHTML = `
                <p>Transaction ID: ${data.transaction_id}</p>
                <p>Merchant Order ID: ${data.merchant_order_id}</p>
                <p>Customer Name: ${data.customer_name}</p>
                <p>Amount: ${data.amount}</p>
                <p>Payment Status: ${data.payment_status}</p>
                <p>Paid At: ${data.pay_at}</p>
            `;
            console.log('Transaction Details2:', data);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while fetching the transaction details.');
        });

    function processPayment() {
        const transactionId = "{{ $transaction_id }}";
        fetch(`/api/payment/${transactionId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Error: ' + data.error);
            } else {
                alert('Payment processed successfully! Status: ' + data.payment_status);
                redirectUrl = data.return_url;
                window.location.href = redirectUrl;
                // Optionally, redirect to a success page or update the UI
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while processing the payment.');
        });
    }

</script>
