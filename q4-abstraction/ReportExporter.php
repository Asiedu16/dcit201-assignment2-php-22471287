//Justina Asiedu

//22471287

//q4-abstraction

<?php

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    // Subclasses must define their own header formatting
    abstract protected function formatHeader(array $columns): string;

    // Subclasses must define their own row formatting
    abstract protected function formatRow(array $row): string;

    // Common footer for all report formats
    protected function formatFooter(int $count): string
    {
        return "Total records: " . $count
            . " | " . $this->stamp($this->date);
    }

    // Common export process
    final public function export(array $rows): string
    {
        // Get column names from the first row
        $columns = !empty($rows) ? array_keys($rows[0]) : [];

        $lines = [];

        // Add header
        $lines[] = $this->formatHeader($columns);

        // Add each data row
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        // Add footer
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}