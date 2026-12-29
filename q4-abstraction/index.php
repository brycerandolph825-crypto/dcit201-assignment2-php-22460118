//Agyeman Randolph Kwesi
//22460118
//Q4

<?php
declare(strict_types=1);

require_once "Exportable.php";
require_once "Timestampable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output");
    }

    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}

$rows = [
    ["ID" => "11111111", "Name" => "Ama", "Score" => 85],
    ["ID" => "22222222", "Name" => "Kwame", "Score" => 72],
    ["ID" => "33333333", "Name" => "Esi", "Score" => 64],
];
