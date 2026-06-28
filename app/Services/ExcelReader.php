<?php

namespace App\Services;

use ZipArchive;
use SimpleXMLElement;

class ExcelReader
{
    public static function parse(string $path, ?string $originalName = null): array
    {
        $ext = $originalName
            ? strtolower(pathinfo($originalName, PATHINFO_EXTENSION))
            : strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if ($ext === 'csv' || $ext === 'txt') {
            return self::parseCsv($path);
        }

        if (in_array($ext, ['xlsx', 'xls'])) {
            return self::parseXlsx($path);
        }

        throw new \InvalidArgumentException("Formato nao suportado: $ext");
    }

    public static function parseCsv(string $path): array
    {
        $rows = [];
        $header = null;

        if (($handle = fopen($path, 'r')) !== false) {
            while (($line = fgetcsv($handle)) !== false) {
                if ($header === null) {
                    $header = array_map('trim', $line);
                    continue;
                }
                $row = [];
                foreach ($header as $i => $col) {
                    $row[$col] = $line[$i] ?? '';
                }
                $rows[] = $row;
            }
            fclose($handle);
        }

        return $rows;
    }

    public static function parseXlsx(string $path): array
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            throw new \RuntimeException('Nao foi possivel abrir o ficheiro XLSX');
        }

        $sharedStrings = [];
        if (($content = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $xml = new SimpleXMLElement($content);
            foreach ($xml->si as $si) {
                $sharedStrings[] = (string) $si->t;
            }
        }

        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheet === false) {
            throw new \RuntimeException('Sheet1 nao encontrada no XLSX');
        }

        $xml = new SimpleXMLElement($sheet);
        $ns = $xml->getNamespaces(true);
        $rows = [];

        $header = null;
        foreach ($xml->sheetData->row ?? [] as $rowXml) {
            $cells = [];
            foreach ($rowXml->c ?? [] as $c) {
                $ref = (string) $c['r'];
                $col = preg_replace('/[0-9]/', '', $ref);
                $type = (string) $c['t'];
                $value = (string) $c->v;

                if ($type === 's') {
                    $value = $sharedStrings[(int) $value] ?? $value;
                }

                $cells[$col] = $value;
            }

            // sort by column letter
            uksort($cells, fn($a, $b) => strcmp($a, $b));
            $values = array_values($cells);

            if ($header === null) {
                $header = array_map('trim', $values);
                continue;
            }

            $row = [];
            foreach ($header as $i => $col) {
                $row[$col] = $values[$i] ?? '';
            }
            $rows[] = $row;
        }

        return $rows;
    }
}
