//Justina Asiedu

//22471287

//q3-polymorphism

<?php

require_once "PaymentMethod.php";

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.00;
    }
}