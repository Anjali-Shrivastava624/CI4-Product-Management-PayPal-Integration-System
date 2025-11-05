<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
	protected $table = 'orders';
	protected $primaryKey = 'id';
	protected $returnType = 'array';
	protected $allowedFields = [
		'user_id',
		'product_id',
		'paypal_order_id',
		'paypal_capture_id',
		'amount',
		'currency',
		'status',
	];

	protected $useTimestamps = true;
	protected $createdField = 'created_at';
	protected $updatedField = 'updated_at';
}





