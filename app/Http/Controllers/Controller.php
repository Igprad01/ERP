<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function filename(string $prefix): string
    {
        return $prefix . '-' . now()->format('Ymd-His') . '.csv';
    }

    protected function streamCsv(string $filename, array $header, iterable $rows)
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $header, ';', '"', '');

            foreach ($rows as $row) {
                fputcsv($handle, $row, ';', '"', '');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
