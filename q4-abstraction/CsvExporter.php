<?php
declare(strict_types=1);

// Name: GBENYO KENNEDY
// Student ID: 22481796
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "csv";
    }

    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }
}
