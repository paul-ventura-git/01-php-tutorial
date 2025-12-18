<?php
require_once '22-interfaces-01.php';

class PayPalPayment implements PaymentGateway
{
    public function pay(float $amount): bool
    {
        // PayPal payment logic
        echo "Paid $amount using PayPal\n";
        return true;
    }
}