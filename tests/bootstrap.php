<?php

use Icepay\WooCommerce\Checkout\PaymentReceipt;
use Icepay\WooCommerce\Checkout\PaymentReturnController;
use Icepay\WooCommerce\Checkout\PaymentRetryController;

class IcepayTestReturnRedirect extends RuntimeException {}

class IcepayTestIntegration extends PaymentReturnController {
	public ?string $redirectedUrl = null;
	protected function redirectTo( string $url ): void {
		$this->redirectedUrl = $url;
		throw new IcepayTestReturnRedirect();
	}
	public function redirect(): void { $this->handle(); }
	public function retryPayment(): void { ( new PaymentRetryController() )->handle(); }
	public function paymentReceivedText( string $text, $order ): string { return ( new PaymentReceipt() )->text( $text, $order ); }
}

require __DIR__ . '/Support/MockIcepayResponses.php';
require __DIR__ . '/Support/OrderFixtures.php';
