<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserIdToOrders extends Migration
{
	public function up()
	{
		$fields = [
			'user_id' => [
				'type' => 'INT',
				'constraint' => 11,
				'unsigned' => true,
				'null' => true,
				'after' => 'id',
			],
		];

		// Check if column exists before adding
		if (!$this->db->fieldExists('user_id', 'orders')) {
			$this->forge->addColumn('orders', $fields);
			$this->forge->addKey('user_id');
		}
	}

	public function down()
	{
		if ($this->db->fieldExists('user_id', 'orders')) {
			$this->forge->dropColumn('orders', 'user_id');
		}
	}
}





