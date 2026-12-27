//Justina Asiedu

//22471287

//q2-inheritance

<?php

class Product
{
    // Constructor property promotion
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    // Get SKU (cannot be overridden)
    final public function getSku(): string
    {
        return $this->sku;
    }

    // Get price (cannot be overridden)
    final public function getPrice(): float
    {
        return $this->price;
    }

    // Apply discount to product price
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price -= ($this->price * $percent / 100);
    }

    // Get product summary
    // Not final because subclasses need to extend it.
    public function getSummary(): string
    {
        return sprintf(
            "%s (%s) - GHS %.2f",
            $this->name,
            $this->sku,
            $this->price
        );
    }
}