<?php
echo "<pre>";
// 1. Regular expression pattern to match an email address
$pattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
$email = "test@example.com";
if (preg_match($pattern, $email)) {
    echo "The email address '$email' is valid.\n";
} else {
    echo "The email address '$email' is invalid.\n";
}
// 2. Regular expression pattern to match a phone number (e.g., (123) 456-7890)
$pattern = "/^\(\d{3}\) \d{3}-\d{4}$/";
$phone = "(123) 456-7890";
if (preg_match($pattern, $phone)) {
    echo "The phone number '$phone' is valid.\n";
} else {
    echo "The phone number '$phone' is invalid.\n";
}
// 3. Using preg_replace to mask part of a credit card number
$creditCard = "1234-5678-9012-3456";
$maskedCard = preg_replace("/\d{12}(\d{4})/", "****-****-****-$1", $creditCard);
echo "Masked credit card number: $maskedCard\n";
