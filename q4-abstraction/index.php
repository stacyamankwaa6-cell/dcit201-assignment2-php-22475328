<?php
// Name: Stacy Amankwaa | ID: 22475328 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

chdir(__DIR__); // so "output" is created inside this question's folder

$rows = [
    ["ID" => "10000001", "Name" => "Ama Mensah", "Score" => 85],
    ["ID" => "10000002", "Name" => "Kofi Boateng", "Score" => 72],
    ["ID" => "10000003", "Name" => "Esi Owusu", "Score" => 64],
];

$exporters = [
    new CsvExporter("DCIT 201 Lab Scores", "2026-12-29"),
    new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-29"),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved to " . saveReport($exporter, $rows, "lab-scores") . "\n\n";
}

try {
    new ReportExporter("Test", "2026-12-29");
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
