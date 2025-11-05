<?php namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\OrderModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $session = session();
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        $products = (new ProductModel())
            ->orderBy('created_at', 'DESC')
            ->findAll(8);

        $ordersModel = new OrderModel();
        $totalProducts = (new ProductModel())->countAllResults();
        $totalOrders = $ordersModel->countAllResults();
        $revenueRow = $ordersModel->selectSum('amount', 'revenue')
            ->where('status', 'completed')
            ->first();
        $totalRevenue = (float)($revenueRow['revenue'] ?? 0);
        $recentOrders = $ordersModel->orderBy('created_at', 'DESC')->findAll(5);

        return view('dashboard/index', [
            'title' => 'Dashboard',
            'user_name' => $session->get('user_name'),
            'products' => $products,
            'kpis' => [
                'totalProducts' => $totalProducts,
                'totalOrders' => $totalOrders,
                'totalRevenue' => $totalRevenue,
            ],
            'recentOrders' => $recentOrders,
        ]);
    }
}
