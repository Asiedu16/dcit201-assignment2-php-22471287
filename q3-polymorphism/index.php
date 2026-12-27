//Justina Asiedu

//22471287

//q3-polymorphism

<?php

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "Checkout.php";

echo "<h1>ONLINE CHECKOUT SYSTEM</h1>";

// Create payment methods
$payments = [

    new MobileMoney(Network::MTN, "0241234567"),

    new CardPayment("1234567890123456"),

    new CashPayment(),

    new BankTransfer("GCB Bank")

];

// Payment amount
$amount = 200.00;

// Initialize total fees
$totalFees = 0.00;

echo "<h2>Payment Results</h2>";

// Process each payment method
foreach ($payments as $payment) {

    echo "<pre>";

    echo checkout($payment, $amount);

    echo "</pre>";

    // Add payment fee to total fees
    $totalFees += $payment->getFee($amount);
}

// Display total fees
echo "<h2>Total Fees</h2>";

echo "Total fees collected: GHS "
    . number_format($totalFees, 2);

// Test invalid mobile money number
echo "<h2>Testing Invalid Phone Number</h2>";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );

} catch (InvalidArgumentException $e) {

    echo "<br>Error: " . $e->getMessage();

}

?>