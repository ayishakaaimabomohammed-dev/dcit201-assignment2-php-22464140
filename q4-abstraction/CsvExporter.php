<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 4: Abstraction

declare(strict_types=1);

class CsvExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    public function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
