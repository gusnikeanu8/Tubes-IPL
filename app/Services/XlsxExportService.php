<?php

namespace App\Services;

class XlsxExportService
{
    /**
     * Menghasilkan biner file .xlsx (OOXML murni) untuk Rekap Pencairan ke Kantor Pusat.
     *
     * @param  array<int, array<int, string|int|float>>  $rows
     * @param  array<int, string>  $headers
     * @param  array<int, int>  $numericColumnIndexes
     */
    public function generateWorkbook(
        string $sheetTitle,
        string $documentHeading,
        string $subtitle,
        array $headers,
        array $rows,
        array $numericColumnIndexes = [],
        ?array $totalsRow = null,
    ): string {
        $worksheetXml = $this->buildWorksheetXml(
            $documentHeading,
            $subtitle,
            $headers,
            $rows,
            $numericColumnIndexes,
            $totalsRow,
        );

        $entries = [
            '[Content_Types].xml' => $this->buildContentTypesXml(),
            '_rels/.rels' => $this->buildRootRelsXml(),
            'xl/workbook.xml' => $this->buildWorkbookXml($sheetTitle),
            'xl/_rels/workbook.xml.rels' => $this->buildWorkbookRelsXml(),
            'xl/styles.xml' => $this->buildStylesXml(),
            'xl/worksheets/sheet1.xml' => $worksheetXml,
        ];

        return $this->buildZipArchive($entries);
    }

    /**
     * @param  array<int, array<int, string|int|float>>  $rows
     * @param  array<int, string>  $headers
     * @param  array<int, int>  $numericColumnIndexes
     * @param  array<int, string|int|float>|null  $totalsRow
     */
    private function buildWorksheetXml(
        string $documentHeading,
        string $subtitle,
        array $headers,
        array $rows,
        array $numericColumnIndexes,
        ?array $totalsRow,
    ): string {
        $columnCount = max(count($headers), 1);
        $widths = array_fill(0, $columnCount, 14.0);

        foreach ($headers as $idx => $header) {
            $widths[$idx] = max($widths[$idx], mb_strlen((string) $header) + 4);
        }

        foreach ($rows as $row) {
            foreach ($row as $idx => $value) {
                $len = mb_strlen((string) $value) + 3;
                $widths[$idx] = min(max($widths[$idx] ?? 14.0, $len), 38.0);
            }
        }

        if ($totalsRow !== null) {
            foreach ($totalsRow as $idx => $value) {
                $len = mb_strlen((string) $value) + 4;
                $widths[$idx] = min(max($widths[$idx] ?? 14.0, $len), 38.0);
            }
        }

        $colsXml = '<cols>';
        foreach ($widths as $idx => $width) {
            $colNum = $idx + 1;
            $colsXml .= '<col min="'.$colNum.'" max="'.$colNum.'" width="'.number_format($width, 2, '.', '').'" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        $sheetData = '<sheetData>';
        $sheetData .= '<row r="1" ht="24" customHeight="1">'.$this->inlineStringCell('A1', $documentHeading, 1).'</row>';
        $sheetData .= '<row r="2" ht="18" customHeight="1">'.$this->inlineStringCell('A2', $subtitle, 2).'</row>';
        $sheetData .= '<row r="3"/>';

        $rowNum = 4;
        $sheetData .= '<row r="'.$rowNum.'" ht="22" customHeight="1">';
        foreach ($headers as $colIdx => $header) {
            $ref = $this->columnLetter($colIdx).$rowNum;
            $sheetData .= $this->inlineStringCell($ref, (string) $header, 3);
        }
        $sheetData .= '</row>';

        foreach ($rows as $row) {
            $rowNum++;
            $sheetData .= '<row r="'.$rowNum.'">';
            foreach ($headers as $colIdx => $_header) {
                $ref = $this->columnLetter($colIdx).$rowNum;
                $value = $row[$colIdx] ?? '';

                if (in_array($colIdx, $numericColumnIndexes, true) && is_numeric($value)) {
                    $sheetData .= $this->numericCell($ref, (float) $value, 5);
                } else {
                    $sheetData .= $this->inlineStringCell($ref, (string) $value, 4);
                }
            }
            $sheetData .= '</row>';
        }

        if ($totalsRow !== null) {
            $rowNum++;
            $sheetData .= '<row r="'.$rowNum.'" ht="20" customHeight="1">';
            foreach ($headers as $colIdx => $_header) {
                $ref = $this->columnLetter($colIdx).$rowNum;
                $value = $totalsRow[$colIdx] ?? '';

                if (in_array($colIdx, $numericColumnIndexes, true) && is_numeric($value)) {
                    $sheetData .= $this->numericCell($ref, (float) $value, 7);
                } else {
                    $sheetData .= $this->inlineStringCell($ref, (string) $value, 6);
                }
            }
            $sheetData .= '</row>';
        }

        $sheetData .= '</sheetData>';

        $lastCol = $this->columnLetter($columnCount - 1);
        $mergeXml = '<mergeCells count="2">'
            .'<mergeCell ref="A1:'.$lastCol.'1"/>'
            .'<mergeCell ref="A2:'.$lastCol.'2"/>'
            .'</mergeCells>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView workbookViewId="0"><pane ySplit="4" topLeftCell="A5" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="18"/>'
            .$colsXml
            .$sheetData
            .$mergeXml
            .'</worksheet>';
    }

    private function inlineStringCell(string $cellRef, string $value, int $styleIndex): string
    {
        $escaped = htmlspecialchars($this->sanitizeXmlString($value), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<c r="'.$cellRef.'" s="'.$styleIndex.'" t="inlineStr"><is><t xml:space="preserve">'.$escaped.'</t></is></c>';
    }

    private function numericCell(string $cellRef, float $value, int $styleIndex): string
    {
        $formatted = number_format($value, 0, '.', '');

        return '<c r="'.$cellRef.'" s="'.$styleIndex.'"><v>'.$formatted.'</v></c>';
    }

    private function columnLetter(int $index): string
    {
        $letter = '';
        $num = $index + 1;

        while ($num > 0) {
            $modulo = ($num - 1) % 26;
            $letter = chr(65 + $modulo).$letter;
            $num = intdiv($num - 1, 26);
        }

        return $letter;
    }

    private function sanitizeXmlString(string $value): string
    {
        return preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value) ?? '';
    }

    private function buildContentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private function buildRootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private function buildWorkbookXml(string $sheetTitle): string
    {
        $safeTitle = htmlspecialchars(mb_substr($sheetTitle, 0, 31), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            .'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="'.$safeTitle.'" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>';
    }

    private function buildWorkbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private function buildStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<numFmts count="1"><numFmt numFmtId="164" formatCode="#,##0"/></numFmts>'
            .'<fonts count="4">'
            .'<font><sz val="10"/><name val="Calibri"/><color rgb="FF102A43"/></font>'
            .'<font><b/><sz val="13"/><name val="Calibri"/><color rgb="FF1E2E7B"/></font>'
            .'<font><sz val="10"/><name val="Calibri"/><color rgb="FF486581"/></font>'
            .'<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>'
            .'</fonts>'
            .'<fills count="4">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF1E2E7B"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFF0F4F8"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="2">'
            .'<border><left/><right/><top/><bottom/><diagonal/></border>'
            .'<border>'
            .'<left style="thin"><color rgb="FFD9E2EC"/></left>'
            .'<right style="thin"><color rgb="FFD9E2EC"/></right>'
            .'<top style="thin"><color rgb="FFD9E2EC"/></top>'
            .'<bottom style="thin"><color rgb="FFD9E2EC"/></bottom>'
            .'<diagonal/>'
            .'</border>'
            .'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="8">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="164" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            .'</cellXfs>'
            .'</styleSheet>';
    }

    /**
     * @param  array<string, string>  $entries
     */
    private function buildZipArchive(array $entries): string
    {
        $localData = '';
        $centralDirectory = '';
        $offset = 0;
        $count = 0;

        foreach ($entries as $filename => $content) {
            $crc = crc32($content);
            $uncompressedSize = strlen($content);
            $compressed = gzdeflate($content, 6);
            $compressedData = $compressed !== false ? $compressed : $content;
            $method = $compressed !== false ? 8 : 0;
            $compressedSize = strlen($compressedData);
            $nameLen = strlen($filename);

            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034B50,
                20,
                0,
                $method,
                0,
                0,
                $crc,
                $compressedSize,
                $uncompressedSize,
                $nameLen,
                0
            ).$filename;

            $localData .= $localHeader.$compressedData;

            $centralDirectory .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014B50,
                20,
                20,
                0,
                $method,
                0,
                0,
                $crc,
                $compressedSize,
                $uncompressedSize,
                $nameLen,
                0,
                0,
                0,
                0,
                0,
                $offset
            ).$filename;

            $offset += strlen($localHeader) + $compressedSize;
            $count++;
        }

        $eocd = pack(
            'VvvvvVVv',
            0x06054B50,
            0,
            0,
            $count,
            $count,
            strlen($centralDirectory),
            $offset,
            0
        );

        return $localData.$centralDirectory.$eocd;
    }
}
