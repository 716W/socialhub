<?php

namespace App\Services;

class CsvParserService
{
    /**
     * @param string $filepath
     * @return \Generator
     */
    public function readCsvLineByLine(string $filepath): \Generator
    {
        if (!file_exists($filepath) || !is_readable($filepath)) {
            throw new \InvalidArgumentException("File not found or unreadable: " . $filepath);
        }

        // Add additional parenthesis to fix the precedence issue
        if (($handle = fopen($filepath, 'r')) !== false) {
            try {
                $headers = fgetcsv($handle, 1000, ',');
                
                // Ensure headers were successfully read
                if ($headers !== false) {
                    while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                        // Skip blank lines or rows that don't match the header count
                        if (count($headers) === count($row)) {
                            yield array_combine($headers, $row);
                        }
                    }
                }
            } finally {
                fclose($handle);
            }
        }
    }
}