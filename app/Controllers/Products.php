<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Products extends BaseController
{
	protected $productModel;

	public function __construct()
	{
		$this->productModel = new ProductModel();
	}

	public function index()
	{
		$products = $this->productModel->orderBy('id', 'DESC')->findAll();
		return view('products/index', [
			'products' => $products,
		]);
	}

	public function show($id)
	{
		$product = $this->productModel->find($id);
		if (!$product) {
			throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Product not found');
		}
		return view('products/show', [
			'product' => $product,
		]);
	}

	public function create()
	{
		return view('products/create');
	}

	public function store()
	{
		$rules = [
			'name' => 'required|min_length[2]|max_length[255]',
			'price' => 'required|decimal',
			'image_file' => 'uploaded[image_file]|is_image[image_file]|max_size[image_file,4096]|mime_in[image_file,image/jpg,image/jpeg,image/png,image/webp]'
		];
		// Make image optional: if not uploaded, remove image rules
		if ($this->request->getFile('image_file')?->getError() === UPLOAD_ERR_NO_FILE) {
			unset($rules['image_file']);
		}
		if (!$this->validate($rules)) {
			return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
		}

		$imageUrl = null;
		$file = $this->request->getFile('image_file');
		if ($file && $file->isValid() && !$file->hasMoved()) {
			$uploadsDir = ROOTPATH . 'public' . DIRECTORY_SEPARATOR . 'uploads';
			if (!is_dir($uploadsDir)) {
				mkdir($uploadsDir, 0755, true);
			}
			$newName = $file->getRandomName();
			$file->move($uploadsDir, $newName);
			$imageUrl = base_url('uploads/' . $newName);
		}

		$this->productModel->insert([
			'name' => $this->request->getPost('name'),
			'description' => $this->request->getPost('description'),
			'price' => $this->request->getPost('price'),
			'image' => $imageUrl,
		]);

		return redirect()->to('/products')->with('message', 'Product created');
	}

	public function edit($id)
	{
		$product = $this->productModel->find($id);
		if (!$product) {
			throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Product not found');
		}
		return view('products/edit', [
			'product' => $product,
		]);
	}

	public function update($id)
	{
		$rules = [
			'name' => 'required|min_length[2]|max_length[255]',
			'price' => 'required|decimal',
			'image_file' => 'is_image[image_file]|max_size[image_file,4096]|mime_in[image_file,image/jpg,image/jpeg,image/png,image/webp]'
		];
		if (!$this->validate($rules)) {
			return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
		}

		$updateData = [
			'name' => $this->request->getPost('name'),
			'description' => $this->request->getPost('description'),
			'price' => $this->request->getPost('price'),
		];
		$file = $this->request->getFile('image_file');
		if ($file && $file->isValid() && !$file->hasMoved()) {
			$uploadsDir = ROOTPATH . 'public' . DIRECTORY_SEPARATOR . 'uploads';
			if (!is_dir($uploadsDir)) {
				mkdir($uploadsDir, 0755, true);
			}
			$newName = $file->getRandomName();
			$file->move($uploadsDir, $newName);
			$updateData['image'] = base_url('uploads/' . $newName);
		}

		$this->productModel->update($id, $updateData);

		return redirect()->to('/products')->with('message', 'Product updated');
	}

	public function delete($id)
	{
		$this->productModel->delete($id);
		return redirect()->to('/products')->with('message', 'Product deleted');
	}
}




