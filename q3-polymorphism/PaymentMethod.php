//Agyeman Randolph Kwesi
//22460118
//Q3

<?php
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}