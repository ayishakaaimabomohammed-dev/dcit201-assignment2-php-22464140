<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 4: Abstraction

declare(strict_types=1);

function saveReport(Exportable $e, array $rows, string $basename): string
{
    // __DIR__ keeps the output folder inside q4-abstraction
    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $path = "output/" . $basename . "." . $e->getFileExtension();
    file_put_contents(__DIR__ . "/" . $path, $e->export($rows));

    return $path;
}
