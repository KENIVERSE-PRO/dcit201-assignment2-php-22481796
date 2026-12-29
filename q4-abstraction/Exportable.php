<?php
declare(strict_types=1);

// Name: GBENYO KENNEDY
// Student ID: 22481796
// Question 4: Abstraction (Report Exporters)

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
