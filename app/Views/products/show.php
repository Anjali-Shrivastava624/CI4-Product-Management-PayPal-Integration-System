<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<p><a href="<?= site_url('products') ?>" class="text-decoration-none">← Back to Products</a></p>

<div class="row g-4">
	<div class="col-12 col-lg-7">
		<div class="card h-100">
			<?php if (!empty($product['image'])): ?>
				<img src="<?= esc($product['image']) ?>" class="card-img-top" alt="<?= esc($product['name']) ?>">
			<?php endif; ?>
			<div class="card-body">
				<h2 class="card-title mb-3"><?= esc($product['name']) ?></h2>
				<p class="card-text"><?= nl2br(esc($product['description'])) ?></p>
			</div>
		</div>
	</div>
	<div class="col-12 col-lg-5">
		<div class="card p-4 shadow-sm">
			<div class="text-center mb-4">
				<div class="text-muted mb-2">Price</div>
				<div class="h2 mb-0 text-primary">$<?= number_format((float)$product['price'], 2) ?></div>
			</div>
			<?php if (!session()->get('isLoggedIn')): ?>
				<div class="alert alert-warning">
					<strong>Login Required!</strong> Please <a href="<?= site_url('auth/login') ?>">login</a> to purchase this product.
				</div>
			<?php else: ?>
				<div class="mb-3">
					<h5 class="text-center mb-3">🛒 Buy Now via PayPal</h5>
				</div>
				<div id="paypal-button-container">
					<div class="text-center">
						<div class="spinner-border text-primary" role="status">
							<span class="visually-hidden">Loading PayPal...</span>
						</div>
						<p class="mt-2 text-muted">Loading payment button...</p>
					</div>
				</div>
				<div id="paypal-error" class="alert alert-danger mt-3" style="display:none;"></div>
			<?php endif; ?>
		</div>
	</div>
</div>

<?php if (session()->get('isLoggedIn')): ?>
<?php 
$paypalClientId = env('PAYPAL_CLIENT_ID');
if (empty($paypalClientId)): ?>
	<div class="alert alert-danger">
		<strong>PayPal Configuration Error!</strong> Please configure PayPal Client ID in .env file.
	</div>
<?php else: ?>
<script src="https://www.paypal.com/sdk/js?client-id=<?= esc($paypalClientId) ?>&currency=USD&intent=capture"></script>
<script>
	(function(){
		// Clear loading spinner
		document.getElementById('paypal-button-container').innerHTML = '';
		
		const csrfTokenName = '<?= csrf_token() ?>';
		const csrfHash = '<?= csrf_hash() ?>';
		const productId = <?= (int)$product['id'] ?>;
		const paypalClientId = '<?= esc($paypalClientId) ?>';
		
		// Check if PayPal SDK loaded
		if (typeof paypal === 'undefined') {
			document.getElementById('paypal-button-container').innerHTML = 
				'<div class="alert alert-danger">PayPal SDK failed to load. Please check your internet connection and try again.</div>';
			return;
		}
		
		try {
			paypal.Buttons({
				style: {
					layout: 'vertical',
					color: 'blue',
					shape: 'rect',
					label: 'paypal'
				},
				createOrder: function(data, actions) {
					return fetch('<?= site_url('payments/create-order') ?>', {
						method: 'POST',
						headers: { 'Content-Type': 'application/json' },
						body: JSON.stringify({ productId: productId, [csrfTokenName]: csrfHash })
					}).then(res => {
						if (!res.ok) {
							throw new Error('Network response was not ok');
						}
						return res.json();
					}).then(data => {
						if(data.error) {
							document.getElementById('paypal-error').style.display = 'block';
							document.getElementById('paypal-error').textContent = 'Error: ' + data.error;
							throw new Error(data.error);
						}
						if (!data.id) {
							throw new Error('No order ID received');
						}
						return data.id;
					}).catch(function(error) {
						console.error('Create order error:', error);
						document.getElementById('paypal-error').style.display = 'block';
						document.getElementById('paypal-error').textContent = 'Error creating order: ' + error.message;
						throw error;
					});
				},
				onApprove: function(data, actions) {
					return fetch('<?= site_url('payments/capture-order') ?>', {
						method: 'POST',
						headers: { 'Content-Type': 'application/json' },
						body: JSON.stringify({ orderId: data.orderID, [csrfTokenName]: csrfHash })
					}).then(res => {
						if (!res.ok) {
							throw new Error('Network response was not ok');
						}
						return res.json();
					}).then(function(details){
						if(details.status === 'COMPLETED'){
							window.location.href = '<?= site_url('payments/success') ?>?order_id=' + data.orderID;
						} else {
							alert('Payment status: ' + details.status);
						}
					}).catch(function(error) {
						console.error('Capture order error:', error);
						alert('Payment processing error: ' + error.message);
					});
				},
				onCancel: function(data) {
					window.location.href = '<?= site_url('payments/cancel') ?>';
				},
				onError: function(err){
					console.error('PayPal error:', err);
					document.getElementById('paypal-error').style.display = 'block';
					document.getElementById('paypal-error').textContent = 'PayPal error: ' + (err.message || 'Unknown error');
				}
			}).render('#paypal-button-container');
		} catch(error) {
			console.error('PayPal button render error:', error);
			document.getElementById('paypal-button-container').innerHTML = 
				'<div class="alert alert-danger">Failed to initialize PayPal button. Error: ' + error.message + '</div>';
		}
	})();
</script>
<?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>




