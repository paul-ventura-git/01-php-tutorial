<?php
require_once '22-interfaces-01.php';

class CheckoutService
{
    private PaymentGateway $paymentGateway;

    public function __construct(PaymentGateway $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    public function checkout(float $amount): void
    {
        $this->paymentGateway->pay($amount);
    }
}