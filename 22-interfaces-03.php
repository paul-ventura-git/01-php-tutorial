<?php
require_once '22-interfaces-01.php';

class StripePayment implements PaymentGateway
{
    public function pay(float $amount): bool
    {
        // Stripe payment logic
        echo "Paid $amount using Stripe\n";
        return true;
    }
}