<?php
// Name: Mohammed Ayisha Kaa-Imabo
// Student ID: 22464140
// Question 4: Abstraction

declare(strict_types=1);

require_once __DIR__ . "/Exportable.php";
require_once __DIR__ . "/Timestampable.php";
require_once __DIR__ . "/ReportExporter.php";
require_once __DIR__ . "/CsvExporter.php";
require_once __DIR__ . "/MarkdownExporter.php";
require_once __DIR__ . "/saveReport.php";

// sample lab scores
$rows = [
    ["name" => "Ama Mensah", "course" => "DCIT 201", "score" => 85],
    ["name" => "Kofi Boateng", "course" => "DCIT 201", "score" => 72],
    ["name" => "Esi Owusu", "course" => "DCIT 201", "score" => 64],
];

$csv = new CsvExporter("Lab Scores", "2026-12-24");
$markdown = new MarkdownExporter("Lab Scores", "2026-12-24");

echo $csv->export($rows) . PHP_EOL . PHP_EOL;
echo $markdown->export($rows) . PHP_EOL . PHP_EOL;

echo "Saved: " . saveReport($csv, $rows, "lab_scores") . PHP_EOL;
echo "Saved: " . saveReport($markdown, $rows, "lab_scores") . PHP_EOL;

// an abstract class cannot be turned into an object
try {
    $report = new ReportExporter("Test", "2026-12-24");
} catch (Error $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}
