<?php

namespace Tests\Unit;

use App\Services\XlsxExportService;
use Tests\TestCase;

class XlsxExportServiceTest extends TestCase
{
    public function test_xlsx_export_service_menghasilkan_arsip_zip_ooxml_yang_valid(): void
    {
        $service = new XlsxExportService;

        $binary = $service->generateWorkbook(
            sheetTitle: 'Rekap Pencairan',
            documentHeading: 'REKAP PENCAIRAN DANA PENSIUN',
            subtitle: 'Periode: 2026-12',
            headers: ['No', 'NIP', 'Nama', 'Total'],
            rows: [
                [1, '198501007', 'Dedi Kurniawan', 448000000],
            ],
            numericColumnIndexes: [3],
            totalsRow: ['', '', 'TOTAL', 448000000],
        );

        $this->assertStringStartsWith("PK\x03\x04", $binary);
        $this->assertStringContainsString('xl/workbook.xml', $binary);
        $this->assertStringContainsString('xl/worksheets/sheet1.xml', $binary);

        $worksheetXml = $this->extractZipEntry($binary, 'xl/worksheets/sheet1.xml');
        $this->assertNotNull($worksheetXml);
        $this->assertStringContainsString('Dedi Kurniawan', $worksheetXml);
        $this->assertStringContainsString('448000000', $worksheetXml);
    }

    private function extractZipEntry(string $zipBinary, string $targetName): ?string
    {
        $offset = 0;
        $len = strlen($zipBinary);

        while ($offset + 30 <= $len) {
            if (substr($zipBinary, $offset, 4) !== "PK\x03\x04") {
                break;
            }

            $header = unpack('Vsig/vver/vflag/vmethod/vmtime/vmdate/Vcrc/Vcsize/Vusize/vnamelen/vextralen', substr($zipBinary, $offset, 30));
            $nameStart = $offset + 30;
            $name = substr($zipBinary, $nameStart, $header['namelen']);
            $dataStart = $nameStart + $header['namelen'] + $header['extralen'];
            $payload = substr($zipBinary, $dataStart, $header['csize']);

            if ($name === $targetName) {
                if ($header['method'] === 8) {
                    $inflated = gzinflate($payload);

                    return $inflated !== false ? $inflated : null;
                }

                return $payload;
            }

            $offset = $dataStart + $header['csize'];
        }

        return null;
    }
}
