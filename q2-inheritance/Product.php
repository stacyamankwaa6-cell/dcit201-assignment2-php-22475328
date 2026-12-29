<?php
// Name: Stacy Amankwaa | ID: 22475328 | Question 2
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,   // protected: subclasses can use it
        protected float $price,
        private string $sku       // private: only Product can use it
    ) {
    }

    // final: subclasses cannot override this
    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        // number_format gives 2 decimal places
        return "{$this->name} ({$this->sku}) - GHS " . number_format($this->price, 2);
    }

    // Written once here; all subclasses inherit it
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be 0 to 100.");
        }
        $this->price -= $this->price * $percent / 100;
    }
}
