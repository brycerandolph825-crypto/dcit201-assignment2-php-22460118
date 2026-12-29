//Agyeman Randolph Kwesi
//22460118
//Q4

<?php
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
