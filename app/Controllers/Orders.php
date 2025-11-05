<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ProductModel;

class Orders extends BaseController
{
    protected $orderModel;
    protected $productModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/auth/login')->with('error', 'Please login first.');
        }

        $userId = $session->get('user_id');
        $orders = $this->orderModel->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Get product details for each order
        $ordersWithProducts = [];
        foreach ($orders as $order) {
            $product = $this->productModel->find($order['product_id']);
            $ordersWithProducts[] = [
                'order' => $order,
                'product' => $product,
            ];
        }

        return view('orders/index', [
            'title' => 'My Purchases',
            'orders' => $ordersWithProducts,
        ]);
    }
}





