//Justina Asiedu

//22471287

//q4-abstraction

<?php

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    // Format Markdown header
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";

        $header .= "| " . implode(" | ", $columns) . " |\n";

        $header .= "| " . implode(
            " | ",
            array_fill(0, count($columns), "---")
        ) . " |";

        return $header;
    }

    // Format Markdown row
    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace(
                ["|", "\r", "\n"],
                ["\\|", " ", " "],
                (string) $value
            ),
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}