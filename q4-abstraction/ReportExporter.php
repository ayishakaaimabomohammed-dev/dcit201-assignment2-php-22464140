<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 4: Abstraction

declare(strict_types=1);

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    // the subclasses must write these two
    abstract public function formatHeader(array $columns): string;
    abstract public function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {
        // the empty line keeps the footer outside a Markdown table
        return PHP_EOL . "Records: " . $count . ". " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        // the column names are the keys of the first row
        $columns = array_keys($rows[0] ?? []);

        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines);
    }
}
