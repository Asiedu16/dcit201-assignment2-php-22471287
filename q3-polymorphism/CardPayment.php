//Justina Asiedu

//22471287

//q3-polymorphism

<?php

require_once "PaymentMethod.php";

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        $lastFour = substr($this->cardNumber, -4);

        return "Card Payment (**** " . $lastFour . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}