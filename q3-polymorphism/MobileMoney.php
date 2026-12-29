//Agyeman Randolph Kwesi
//22460118
//Q3
<?php

declare(strict_types=1);

require_once "PaymentMethod.php";
require_once "Network.php";

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/\A0[0-9]{9}\z/', $phone)) {
            throw new InvalidArgumentException("Invalid mobile money number: $phone");
        }
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
