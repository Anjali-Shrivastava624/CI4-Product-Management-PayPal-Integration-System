<?php

namespace App\Controllers;

use App\Config\Paypal as PaypalConfig;
use App\Models\OrderModel;
use App\Models\ProductModel;

class Payments extends BaseController
{
	protected PaypalConfig $paypal;
	protected OrderModel $orders;
	protected ProductModel $products;

	public function __construct()
	{
		$this->paypal = new PaypalConfig();
		$this->orders = new OrderModel();
		$this->products = new ProductModel();
	}

	public function createOrder()
	{
		if ($this->request->getMethod() !== 'POST') {
			return $this->response->setStatusCode(405);
		}
		$productId = (int) ($this->request->getJSON(true)['productId'] ?? 0);
		$product = $this->products->find($productId);
		if (!$product) {
			return $this->response->setStatusCode(404)->setJSON(['error' => 'Product not found']);
		}

		$accessToken = $this->getAccessToken();
		if (!$accessToken) {
			return $this->response->setStatusCode(500)->setJSON(['error' => 'PayPal auth failed']);
		}

		$payload = [
			'intent' => 'CAPTURE',
			'purchase_units' => [[
				'amount' => [
					'currency_code' => 'USD',
					'value' => number_format((float)$product['price'], 2, '.', ''),
				],
				'description' => $product['name'],
			]],
		];

		$ch = curl_init($this->paypal->apiBase() . '/v2/checkout/orders');
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json',
				'Authorization: Bearer ' . $accessToken,
			],
			CURLOPT_POSTFIELDS => json_encode($payload),
		]);
		$result = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$data = json_decode($result, true);
		if ($httpCode >= 400 || empty($data['id'])) {
			return $this->response->setStatusCode(500)->setJSON(['error' => 'Create order failed', 'details' => $data]);
		}

		$session = session();
		
		$this->orders->insert([
			'user_id' => $session->get('user_id'),
			'product_id' => $productId,
			'paypal_order_id' => $data['id'],
			'amount' => $product['price'],
			'currency' => 'USD',
			'status' => 'created',
		]);

		return $this->response->setJSON(['id' => $data['id']]);
	}

	public function captureOrder()
	{
		if ($this->request->getMethod() !== 'POST') {
			return $this->response->setStatusCode(405);
		}
		$orderId = (string) ($this->request->getJSON(true)['orderId'] ?? '');
		if ($orderId === '') {
			return $this->response->setStatusCode(400)->setJSON(['error' => 'Missing orderId']);
		}

		$accessToken = $this->getAccessToken();
		if (!$accessToken) {
			return $this->response->setStatusCode(500)->setJSON(['error' => 'PayPal auth failed']);
		}

		$ch = curl_init($this->paypal->apiBase() . '/v2/checkout/orders/' . urlencode($orderId) . '/capture');
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json',
				'Authorization: Bearer ' . $accessToken,
			],
			CURLOPT_POSTFIELDS => '{}',
		]);
		$result = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$data = json_decode($result, true);
		if ($httpCode >= 400) {
			return $this->response->setStatusCode(500)->setJSON(['error' => 'Capture failed', 'details' => $data]);
		}

		$status = $data['status'] ?? 'UNKNOWN';
		$captureId = $data['purchase_units'][0]['payments']['captures'][0]['id'] ?? null;

		$orderRow = $this->orders->where('paypal_order_id', $orderId)->first();
		if ($orderRow) {
			$this->orders->update($orderRow['id'], [
				'status' => strtolower($status),
				'paypal_capture_id' => $captureId,
			]);
		}

		return $this->response->setJSON(['status' => $status, 'capture_id' => $captureId]);
	}

	public function success()
	{
		$session = session();
		if (!$session->get('isLoggedIn')) {
			return redirect()->to('/auth/login');
		}

		$orderId = $this->request->getGet('order_id');
		$order = null;
		$product = null;

		if ($orderId) {
			$order = $this->orders->where('paypal_order_id', $orderId)->first();
			if ($order) {
				$product = $this->products->find($order['product_id']);
			}
		}

		return view('payments/success', [
			'title' => 'Payment Successful',
			'order' => $order,
			'product' => $product,
		]);
	}

	public function cancel()
	{
		$session = session();
		if (!$session->get('isLoggedIn')) {
			return redirect()->to('/auth/login');
		}

		return view('payments/cancel', [
			'title' => 'Payment Cancelled',
		]);
	}

	private function getAccessToken(): ?string
	{
		$ch = curl_init($this->paypal->apiBase() . '/v1/oauth2/token');
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_USERPWD => $this->paypal->clientId . ':' . $this->paypal->secret,
			CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
		]);
		$result = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		if ($httpCode >= 400) {
			return null;
		}
		$data = json_decode($result, true);
		return $data['access_token'] ?? null;
	}
}





