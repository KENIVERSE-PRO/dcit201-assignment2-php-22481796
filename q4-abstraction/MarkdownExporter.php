<?php
declare(strict_types=1);

// Name: GBENYO KENNEDY
// Student ID: 22481796
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "md";
    }

    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}\n\n";
        $headerLine = "| " . implode(" | ", $columns) . " |";
        $separator = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
        return $heading . $headerLine . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }
}
