<?php
declare(strict_types=1);

// Name: GBENYO KENNEDY
// Student ID: 22481796
// Question 4: Abstraction - Test Program

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

echo "=== Q4: Abstraction (Report Exporters) ===\n\n";

$rows = [
    ["Student ID" => "22481796", "Name" => "Gbenyo Kennedy", "Score" => 88],
    ["Student ID" => "22481102", "Name" => "Ama Mensah", "Score" => 79],
    ["Student ID" => "22481954", "Name" => "Kofi Boateng", "Score" => 92],
];

$csvExporter = new CsvExporter("DCIT 201 Lab Scores", "2026-12-28");
$mdExporter  = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-28");

echo "--- CSV Export ---\n";
echo $csvExporter->export($rows) . "\n";
$csvPath = saveReport($csvExporter, $rows, "lab_scores");
echo "Saved CSV to: {$csvPath}\n\n";

echo "--- Markdown Export ---\n";
echo $mdExporter->export($rows) . "\n";
$mdPath = saveReport($mdExporter, $rows, "lab_scores");
echo "Saved Markdown to: {$mdPath}\n\n";

// try/catch: ReportExporter cannot be instantiated
try {
    $exporter = new ReportExporter("Test", "2026-12-28");
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . "\n";
}
