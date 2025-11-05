<?php

namespace App\Config;

use CodeIgniter\Config\BaseConfig;

class Paypal extends BaseConfig
{
	public string $clientId;
	public string $secret;
	public string $environment; // 'sandbox' or 'live'

	public function __construct()
	{
		parent::__construct();
		$this->clientId = (string) env('PAYPAL_CLIENT_ID', '');
		$this->secret = (string) env('PAYPAL_SECRET', '');
		$this->environment = (string) env('PAYPAL_ENV', 'sandbox');
	}

	public function apiBase(): string
	{
		return $this->environment === 'live'
			? 'https://api-m.paypal.com'
			: 'https://api-m.sandbox.paypal.com';
	}
}





