//Justina Asiedu

//22471287

//q2-inheritance

<?php

require_once "Product.php";

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException(
                "Warranty months cannot be negative."
            );
        }

        $this->warrantyMonths = $warrantyMonths;
    }

    // Extend product summary
    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Warranty: " . $this->warrantyMonths . " months";
    }
}