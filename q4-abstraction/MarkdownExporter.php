//Agyeman Randolph Kwesi
//24460118
//Q4
<?php
declare(strict_types=1);

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $line = str_repeat("| --- ", count($columns)) . "|";

        return "# $this->title\n\n" . $this->formatRow($columns) . "\n" . $line;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}