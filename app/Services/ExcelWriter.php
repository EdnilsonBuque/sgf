<?php

namespace App\Services;

use ZipArchive;

class ExcelWriter
{
    private array $columns = [];
    private array $rows = [];
    private array $formulas = [];
    private string $sheetTitle = 'Folha';

    public function setSheetTitle(string $title): self
    {
        $this->sheetTitle = $title;
        return $this;
    }

    public function setColumns(array $columns): self
    {
        $this->columns = $columns;
        return $this;
    }

    public function addRow(array $row): self
    {
        $this->rows[] = $row;
        return $this;
    }

    public function addRows(array $rows): self
    {
        $this->rows = array_merge($this->rows, $rows);
        return $this;
    }

    public function addFormula(int $rowIndex, int $colIndex, string $formula): self
    {
        $this->formulas["{$rowIndex}_{$colIndex}"] = $formula;
        return $this;
    }

    public function getColumnLetter(int $index): string
    {
        $letters = '';
        while ($index >= 0) {
            $letters = chr(65 + ($index % 26)) . $letters;
            $index = (int)($index / 26) - 1;
        }
        return $letters;
    }

    public function build(string $filePath): string
    {
        $zip = new ZipArchive;
        if ($zip->open($filePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Nao foi possivel criar o ficheiro XLSX');
        }

        $colCount = count($this->columns);
        $rowCount = count($this->rows);
        $lastCol = $this->getColumnLetter($colCount - 1);
        $lastRow = $rowCount + 2;

        $zip->addFromString('[Content_Types].xml', $this->buildContentTypes());
        $zip->addFromString('_rels/.rels', $this->buildRels());
        $zip->addFromString('xl/workbook.xml', $this->buildWorkbook());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->buildWorkbookRels());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->buildSheet($colCount, $rowCount, $lastCol));
        $zip->addFromString('xl/styles.xml', $this->buildStyles());
        $zip->close();

        return $filePath;
    }

    private function buildContentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>';
    }

    private function buildRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>';
    }

    private function buildWorkbook(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
          xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="' . $this->escapeXml($this->sheetTitle) . '" sheetId="1" r:id="rId1"/>
  </sheets>
</workbook>';
    }

    private function buildWorkbookRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>';
    }

    private function buildStyles(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="3">
    <font><sz val="11"/><name val="Calibri"/></font>
    <font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
    <font><b/><sz val="12"/><color rgb="FF1A237E"/><name val="Calibri"/></font>
  </fonts>
  <fills count="3">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF4F46E5"/></patternFill></fill>
  </fills>
  <borders count="2">
    <border><left/><right/><top/><bottom/><diagonal/></border>
    <border>
      <left style="thin"><color auto="1"/></left>
      <right style="thin"><color auto="1"/></right>
      <top style="thin"><color auto="1"/></top>
      <bottom style="thin"><color auto="1"/></bottom>
    </border>
  </borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs count="5">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>
    <xf numFmtId="0" fontId="1" fillId="2" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" applyBorder="1"/>
    <xf numFmtId="4" fontId="0" fillId="0" borderId="1" applyNumberFormat="1" applyBorder="1"/>
    <xf numFmtId="0" fontId="2" fillId="0" borderId="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>
  </cellXfs>
</styleSheet>';
    }

    private function buildSheet(int $colCount, int $rowCount, string $lastCol): string
    {
        $lastRow = $rowCount + 2;
        $totalRow = $rowCount + 2;

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <cols>';
        for ($i = 0; $i < $colCount; $i++) {
            $width = $i === 0 ? 22 : 15;
            $xml .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $width . '" customWidth="1"/>';
        }
        $xml .= '</cols>
  <sheetData>';

        // Header row (style 1 = blue bg, white bold)
        $xml .= '<row r="1" spans="1:' . $colCount . '">';
        foreach ($this->columns as $i => $col) {
            $colLetter = $this->getColumnLetter($i);
            $xml .= '<c r="' . $colLetter . '1" t="inlineStr" s="1"><is><t>' . $this->escapeXml($col['label']) . '</t></is></c>';
        }
        $xml .= '</row>';

        // Data rows
        foreach ($this->rows as $ri => $row) {
            $rowNum = $ri + 2;
            $xml .= '<row r="' . $rowNum . '" spans="1:' . $colCount . '">';
            foreach ($row as $ci => $value) {
                $colLetter = $this->getColumnLetter($ci);
                $key = "{$rowNum}_{$ci}";

                if (isset($this->formulas[$key])) {
                    $xml .= '<c r="' . $colLetter . $rowNum . '" s="4"><f>' . $this->formulas[$key] . '</f></c>';
                } elseif (is_numeric($value) && $ci > 0) {
                    $xml .= '<c r="' . $colLetter . $rowNum . '" s="3"><v>' . $value . '</v></c>';
                } else {
                    $xml .= '<c r="' . $colLetter . $rowNum . '" t="inlineStr" s="2"><is><t>' . $this->escapeXml((string)$value) . '</t></is></c>';
                }
            }
            $xml .= '</row>';
        }

        // Total row (style 4 = bold right-aligned)
        $dataStart = 2;
        $dataEnd = $rowCount + 1;
        $xml .= '<row r="' . $totalRow . '" spans="1:' . $colCount . '">';
        $xml .= '<c r="A' . $totalRow . '" t="inlineStr" s="4"><is><t>TOTAL</t></is></c>';
        for ($ci = 1; $ci < $colCount; $ci++) {
            $colLetter = $this->getColumnLetter($ci);
            $xml .= '<c r="' . $colLetter . $totalRow . '" s="4"><f>SUM(' . $colLetter . $dataStart . ':' . $colLetter . $dataEnd . ')</f></c>';
        }
        $xml .= '</row>';

        $xml .= '</sheetData>';

        // Auto-filter
        $xml .= '<autoFilter ref="A1:' . $lastCol . $dataEnd . '"/>';

        $xml .= '</worksheet>';
        return $xml;
    }

    private function escapeXml(string $str): string
    {
        return htmlspecialchars($str, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
