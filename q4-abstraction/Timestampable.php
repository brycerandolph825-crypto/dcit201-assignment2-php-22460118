//Agyeman Randolph Kwesi
//22460118
//Q4

<?php
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
