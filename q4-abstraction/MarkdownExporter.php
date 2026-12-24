<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 4: Abstraction

declare(strict_types=1);

class MarkdownExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        // title, empty line, column names, then the line under them
        $heading = "# " . $this->title . PHP_EOL . PHP_EOL;
        $names = "| " . implode(" | ", $columns) . " |" . PHP_EOL;
        $divider = "|" . str_repeat(" --- |", count($columns));

        return $heading . $names . $divider;
    }

    public function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
