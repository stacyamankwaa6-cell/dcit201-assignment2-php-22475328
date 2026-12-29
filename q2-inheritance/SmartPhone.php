<?php
// Name: Stacy Amankwaa | ID: 22475328 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        // builds on ElectronicItem's summary
        return parent::getSummary() . ", {$this->storageGb}GB storage";
    }
}
