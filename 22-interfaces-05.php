<?php
require_once '22-interfaces-01.php';
require_once '22-interfaces-02.php';
require_once '22-interfaces-04.php';

$paymentMethod = new PayPalPayment();
// $paymentMethod = new StripePayment();

$checkout = new CheckoutService($paymentMethod);
$checkout->checkout(100.00);