<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $productModel = new ProductModel();
        $featuredProducts = $productModel->orderBy('created_at', 'DESC')->findAll(6);
        
        return view('home/index', [
            'title' => 'Home',
            'products' => $featuredProducts
        ]);
    }
}
