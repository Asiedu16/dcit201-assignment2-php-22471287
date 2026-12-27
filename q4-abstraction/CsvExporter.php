//Justina Asiedu

//22471287

//q4-abstraction

<?php

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{
    // Format CSV header
    protected function formatHeader(array $columns): string
    {
        return implode(",", array_map(
            fn($column) => $this->escapeCsv((string) $column),
            $columns
        ));
    }

    // Format CSV row
    protected function formatRow(array $row): string
    {
        return implode(",", array_map(
            fn($value) => $this->escapeCsv((string) $value),
            array_values($row)
        ));
    }

    // Escape special CSV characters
    private function escapeCsv(string $value): string
    {
        if (strpbrk($value, ",\"\r\n") !== false) {
            return '"' . str_replace('"', '""', $value) . '"';
        }

        return $value;
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}