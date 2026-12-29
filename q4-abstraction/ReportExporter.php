//Agyeman Randolph Kwesi
//22460118
//Q4

<?php
declare(strict_types=1);

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [$this->formatHeader(array_keys($rows[0]))];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }


        $lines[] = "";
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}
