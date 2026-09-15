<!DOCTYPE html>
<?php
// Load payment gateway public keys from server-side config if available
$psConfig = null;
if (file_exists(__DIR__ . '/trans/paystack_config.php')) {
  $psConfig = require __DIR__ . '/trans/paystack_config.php';
}
$fwConfig = null;
if (file_exists(__DIR__ . '/trans/flutterwave_config.php')) {
  $fwConfig = require __DIR__ . '/trans/flutterwave_config.php';
}
$PAYSTACK_PUBLIC_KEY = htmlspecialchars($psConfig['public_key'] ?? 'YOUR_PAYSTACK_PUBLIC_KEY', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$FLUTTERWAVE_PUBLIC_KEY = htmlspecialchars($fwConfig['public_key'] ?? 'YOUR_FLUTTERWAVE_PUBLIC_KEY', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
  <meta charset="UTF-8">
  <title>Modern Checkout Page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8fafc; }
    .checkout-container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 16px rgba(0,0,0,0.07); padding: 32px; }
    .nav-tabs .nav-link.active { background: #0d6efd; color: #fff; }
    .tab-pane { padding-top: 24px; }
    .payment-btn { width: 100%; margin-bottom: 12px; }
    .form-label { font-weight: 500; }
  </style>
</head>
<body>
<div class="checkout-container">
  <!-- Product Summary Card -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body d-flex align-items-center">
      <img src="pics/art1.jpg" alt="Product" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
      <div>
        <h6 class="mb-1">Sample Artwork</h6>
        <div class="text-muted small">Qty: 1</div>
        <div class="fw-bold">₦10,000</div>
      </div>
    </div>
  </div>
  <h2 class="mb-4 text-center">Checkout</h2>
  <ul class="nav nav-tabs mb-3" id="mainTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button" role="tab">
        <i class="bi bi-truck"></i> Shipping
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment" type="button" role="tab">
        <i class="bi bi-credit-card"></i> Payment
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="review-tab" data-bs-toggle="tab" data-bs-target="#review" type="button" role="tab">
        <i class="bi bi-clipboard-check"></i> Review
      </button>
    </li>
  </ul>
  <div class="tab-content" id="mainTabsContent">
    <!-- Shipping Tab -->
    <div class="tab-pane fade show active" id="shipping" role="tabpanel">
      <div class="card p-4 mb-3">
        <form id="shippingForm">
          <div class="mb-3">
            <label for="fullName" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="fullName" required>
          </div>
          <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control" id="address" required>
          </div>
          <div class="mb-3">
            <label for="city" class="form-label">City</label>
            <input type="text" class="form-control" id="city" required>
          </div>
          <button type="button" class="btn btn-primary float-end" onclick="nextTab('payment-tab')">Next</button>
        </form>
      </div>
    </div>
    <!-- Payment Tab -->
    <div class="tab-pane fade" id="payment" role="tabpanel">
      <div class="card p-4 mb-3">
        <h5 class="mb-3">Select Payment Method</h5>
        <ul class="nav nav-pills mb-3" id="paymentTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="paystack-tab" data-bs-toggle="tab" data-bs-target="#paystack" type="button" role="tab">
              <i class="bi bi-cash-coin"></i> Paystack
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="flutterwave-tab" data-bs-toggle="tab" data-bs-target="#flutterwave" type="button" role="tab">
              <i class="bi bi-lightning-charge"></i> Flutterwave
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="googlepay-tab" data-bs-toggle="tab" data-bs-target="#googlepay" type="button" role="tab">
              <i class="bi bi-google"></i> Google Pay
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="leatherback-tab" data-bs-toggle="tab" data-bs-target="#leatherback" type="button" role="tab">
              <i class="bi bi-wallet2"></i> Leatherback
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="paypal-tab" data-bs-toggle="tab" data-bs-target="#paypal" type="button" role="tab">
              <i class="bi bi-paypal"></i> PayPal
            </button>
          </li>
        </ul>
        <div class="tab-content" id="paymentTabsContent">
          <!-- Paystack -->
          <div class="tab-pane fade show active" id="paystack" role="tabpanel">
            <button class="btn btn-success payment-btn" onclick="payWithPaystack()">Pay with Paystack</button>
          </div>
          <!-- Flutterwave -->
          <div class="tab-pane fade" id="flutterwave" role="tabpanel">
            <button class="btn btn-warning payment-btn" onclick="makeFlutterwavePayment()">Pay with Flutterwave</button>
          </div>
          <!-- Google Pay -->
          <div class="tab-pane fade" id="googlepay" role="tabpanel">
            <div id="google-pay-button-container"></div>
          </div>
          <!-- Leatherback -->
          <div class="tab-pane fade" id="leatherback" role="tabpanel">
            <button class="btn btn-info payment-btn" onclick="payWithLeatherback()">Pay with Leatherback</button>
          </div>
          <!-- PayPal -->
          <div class="tab-pane fade" id="paypal" role="tabpanel">
            <div id="paypal-button-container"></div>
          </div>
        </div>
        <button type="button" class="btn btn-secondary mt-3" onclick="prevTab('shipping-tab')">Back</button>
        <button type="button" class="btn btn-primary float-end mt-3" onclick="nextTab('review-tab')">Next</button>
      </div>
    </div>
    <!-- Review Tab -->
    <div class="tab-pane fade" id="review" role="tabpanel">
      <div class="card p-4 mb-3">
        <h5 class="mb-3">Review & Submit</h5>
        <div class="mb-2"><strong>Name:</strong> <span id="reviewName"></span></div>
        <div class="mb-2"><strong>Address:</strong> <span id="reviewAddress"></span></div>
        <div class="mb-2"><strong>Payment Method:</strong> <span id="reviewPayment"></span></div>
        <button type="button" class="btn btn-secondary" onclick="prevTab('payment-tab')">Back</button>
        <button type="button" class="btn btn-success float-end" onclick="submitOrder()">Submit Order</button>
      </div>
    </div>
  </div>
</div>
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Payment Gateway Scripts -->
<script src="https://js.paystack.co/v1/inline.js"></script>
<script src="https://checkout.flutterwave.com/v3.js"></script>
<script src="https://www.paypal.com/sdk/js?client-id=YOUR_PAYPAL_CLIENT_ID&currency=USD"></script>
<script src="https://checkout.leatherback.co/sdk.js"></script>
<script src="https://pay.google.com/gp/p/js/pay.js" async></script>
<script>
function nextTab(tabId) {
  const tabTrigger = new bootstrap.Tab(document.getElementById(tabId));
  tabTrigger.show();
  if (tabId === 'review-tab') {
    document.getElementById('reviewName').textContent = document.getElementById('fullName').value;
    document.getElementById('reviewAddress').textContent = document.getElementById('address').value + ', ' + document.getElementById('city').value;
    // Get selected payment method
    const activePayment = document.querySelector('#paymentTabs .nav-link.active');
    document.getElementById('reviewPayment').textContent = activePayment ? activePayment.textContent : '';
  }
}
function prevTab(tabId) {
  const tabTrigger = new bootstrap.Tab(document.getElementById(tabId));
  tabTrigger.show();
}
function submitOrder() {
  alert('Order submitted successfully!');
}
function payWithPaystack() {
  var handler = PaystackPop.setup({
  key: '<?= $PAYSTACK_PUBLIC_KEY ?>',
    email: 'customer@example.com',
    amount: 10000 * 100, // Amount in kobo
    currency: 'NGN',
    callback: function(response) {
      window.location.href = '/iwalewa/thank-you?payment_id=' + encodeURIComponent(response.reference) + '&payment_method=paystack';
    },
    onClose: function() {
      alert('Transaction was not completed.');
    }
  });
  handler.openIframe();
}
function makeFlutterwavePayment() {
  FlutterwaveCheckout({
    public_key: '<?= $FLUTTERWAVE_PUBLIC_KEY ?>',
    tx_ref: 'tx_' + Date.now(),
    amount: 10000,
    currency: 'NGN',
    payment_options: 'card,ussd,banktransfer',
    customer: {
      email: 'customer@example.com',
      phone_number: '07000000000',
      name: 'John Doe',
    },
    callback: function (data) {
      window.location.href = '/iwalewa/thank-you?payment_id=' + encodeURIComponent(data.tx_ref) + '&payment_method=flutterwave';
    },
    onclose: function() {
      alert('Payment cancelled.');
    },
  });
}
paypal.Buttons({
  createOrder: function(data, actions) {
    return actions.order.create({
      purchase_units: [{ amount: { value: '100.00' } }]
    });
  },
  onApprove: function(data, actions) {
    return actions.order.capture().then(function(details) {
      window.location.href = '/iwalewa/thank-you?payment_id=' + encodeURIComponent(data.orderID) + '&payment_method=paypal';
    });
  }
}).render('#paypal-button-container');
function payWithLeatherback() {
  LeatherbackCheckout({
    key: "YOUR_LEATHERBACK_PUBLIC_KEY", // Replace with your Leatherback public key
    amount: 10000, // Amount in the smallest currency unit (e.g., kobo for NGN)
    currency: "NGN",
    customer: {
      email: "customer@example.com",
      name: "John Doe"
    },
    reference: "txn_" + Date.now(),
    onSuccess: function(response) {
      window.location.href = '/iwalewa/thank-you?payment_id=' + encodeURIComponent(response.reference) + '&payment_method=leatherback';
    },
    onClose: function() {
      alert("Leatherback payment closed or cancelled.");
    }
  });
}
function onGooglePayLoaded() {
  const paymentsClient = new google.payments.api.PaymentsClient({environment: 'TEST'});
  const button = paymentsClient.createButton({
    onClick: onGooglePayButtonClicked
  });
  document.getElementById('google-pay-button-container').appendChild(button);
}

function onGooglePayButtonClicked() {
  const paymentsClient = new google.payments.api.PaymentsClient({environment: 'TEST'});
  const paymentDataRequest = {
    apiVersion: 2,
    apiVersionMinor: 0,
    allowedPaymentMethods: [{
      type: 'CARD',
      parameters: {
        allowedAuthMethods: ['PAN_ONLY', 'CRYPTOGRAM_3DS'],
        allowedCardNetworks: ['VISA', 'MASTERCARD']
      },
      tokenizationSpecification: {
        type: 'PAYMENT_GATEWAY',
        parameters: {
          gateway: 'example', // Replace with your gateway
          gatewayMerchantId: 'exampleGatewayMerchantId'
        }
      }
    }],
    merchantInfo: {
      merchantId: '01234567890123456789', // Replace with your merchant ID
      merchantName: 'Demo Merchant'
    },
    transactionInfo: {
      totalPriceStatus: 'FINAL',
      totalPrice: '100.00',
      currencyCode: 'NGN',
      countryCode: 'NG'
    }
  };
  paymentsClient.loadPaymentData(paymentDataRequest)
    .then(function(paymentData) {
      alert('Google Pay payment successful!');
      // Process paymentData here
    })
    .catch(function(err) {
      alert('Google Pay payment failed or cancelled.');
    });
}

if (window.google && window.google.payments) {
  onGooglePayLoaded();
} else {
  window.addEventListener('load', function() {
    if (window.google && window.google.payments) {
      onGooglePayLoaded();
    }
  });
}
</script>
</body>
</html>
