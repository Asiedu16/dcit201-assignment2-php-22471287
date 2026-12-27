//Justina Asiedu

//22471287

//q2-inheritance

<?php

require_once "ElectronicItem.php";

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        if ($storageGB <= 0) {
            throw new InvalidArgumentException(
                "Storage must be greater than zero."
            );
        }

        $this->storageGB = $storageGB;
    }

    // Extend electronic item summary
    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Storage: " . $this->storageGB . "GB";
    }
}