//Justina Asiedu

//22471287

//q3-polymorphism

<?php

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}