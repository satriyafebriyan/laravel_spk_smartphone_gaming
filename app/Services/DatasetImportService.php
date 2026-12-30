<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use ZipArchive;

class DatasetImportService
{
    /**
     * Parse uploaded .xlsx (sheet Data_Alternatif or first sheet) or .csv file.
     *
     * @return array{out: array<int, array<string, mixed>>, skip: int}
     */
    public function parseFile(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if ($ext === 'xlsx') {
            $rows = $this->readXlsx($path);
        } elseif ($ext === 'csv' || $ext === 'txt') {
            $rows = $this->readCsv(file_get_contents($path));
        } else {
            throw new \RuntimeException('Format file harus .xlsx atau .csv.');
        }

        return $this->parseRows($rows);
    }

    private function readXlsx(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new \RuntimeException('File bukan .xlsx yang valid.');
        }

        try {
            $wbXml = $zip->getFromName('xl/workbook.xml');
            $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
            if ($wbXml === false || $relsXml === false) {
                throw new \RuntimeException('Struktur file .xlsx tidak valid.');
            }

            $wb = simplexml_load_string($wbXml);
            $wb->registerXPathNamespace('s', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            $sheets = $wb->xpath('//s:sheets/s:sheet');
            if (empty($sheets)) {
                throw new \RuntimeException('Worksheet tidak ditemukan di dalam .xlsx.');
            }

            $selected = $sheets[0];
            foreach ($sheets as $sh) {
                if ((string) $sh['name'] === 'Data_Alternatif') {
                    $selected = $sh;
                    break;
                }
            }

            $rAttrs = $selected->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
            $rid = (string) ($rAttrs['id'] ?? '');

            $rels = simplexml_load_string($relsXml);
            $target = null;
            foreach ($rels->Relationship as $rel) {
                if ((string) $rel['Id'] === $rid) {
                    $target = (string) $rel['Target'];
                    break;
                }
            }
            if (!$target) {
                throw new \RuntimeException('Relasi worksheet tidak ditemukan.');
            }

            $sheetPath = str_starts_with($target, '/') ? ltrim($target, '/') : 'xl/' . ltrim($target, '/');
            $sheetXml = $zip->getFromName($sheetPath);
            if ($sheetXml === false) {
                throw new \RuntimeException('Isi worksheet tidak dapat dibaca.');
            }

            $sharedStrings = [];
            $ssXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($ssXml !== false) {
                $ss = simplexml_load_string($ssXml);
                $ss->registerXPathNamespace('s', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                foreach ($ss->xpath('//s:si') as $si) {
                    $parts = [];
                    foreach ($si->xpath('.//s:t') as $t) {
                        $parts[] = (string) $t;
                    }
                    $sharedStrings[] = implode('', $parts);
                }
            }

            $shObj = simplexml_load_string($sheetXml);
            $shObj->registerXPathNamespace('s', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

            $rows = [];
            foreach ($shObj->xpath('//s:sheetData/s:row') as $rowNode) {
                $row = [];
                foreach ($rowNode->c as $cell) {
                    $ref = (string) $cell['r'];
                    $colLetters = preg_replace('/\d+/', '', $ref);
                    $colIdx = 0;
                    for ($k = 0; $k < strlen($colLetters); $k++) {
                        $colIdx = $colIdx * 26 + (ord($colLetters[$k]) - 64);
                    }
                    $colIdx = max(0, $colIdx - 1);

                    $type = (string) $cell['t'];
                    if ($type === 's') {
                        $row[$colIdx] = $sharedStrings[(int) $cell->v] ?? '';
                    } elseif ($type === 'inlineStr') {
                        $row[$colIdx] = (string) ($cell->is->t ?? '');
                    } else {
                        $row[$colIdx] = isset($cell->v) ? (string) $cell->v : '';
                    }
                }
                if (!empty($row)) {
                    $maxIdx = max(array_keys($row));
                    $dense = [];
                    for ($c = 0; $c <= $maxIdx; $c++) {
                        $dense[] = $row[$c] ?? '';
                    }
                    $rows[] = $dense;
                }
            }

            return $rows;
        } finally {
            $zip->close();
        }
    }

    private function readCsv(string $text): array
    {
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
        $lines = preg_split("/\r\n|\n|\r/", $text);
        $first = $lines[0] ?? '';
        $sep = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';

        $rows = [];
        $fp = fopen('php://temp', 'r+');
        fwrite($fp, $text);
        rewind($fp);
        while (($data = fgetcsv($fp, 0, $sep)) !== false) {
            if ($data !== [null]) {
                $rows[] = $data;
            }
        }
        fclose($fp);

        return $rows;
    }

    private function toNumber(mixed $val, int $criterionIdx): float
    {
        $s = trim((string) ($val ?? ''));
        $s = preg_replace('/^Rp\s*/i', '', $s);

        if (($criterionIdx === 0 || $criterionIdx === 5) && preg_match('/^\d{1,3}(\.\d{3})+$/', $s)) {
            $s = str_replace('.', '', $s);
        }
        if (preg_match('/^\d+,\d+$/', $s)) {
            $s = str_replace(',', '.', $s);
        }

        return is_numeric($s) ? (float) $s : NAN;
    }

    private function parseRows(array $rows): array
    {
        $header = array_map(static fn ($x) => strtolower(trim((string) ($x ?? ''))), $rows[0] ?? []);
        $find = static function (string $prefix) use ($header): int {
            foreach ($header as $idx => $h) {
                if (str_starts_with($h, $prefix)) {
                    return $idx;
                }
            }

            return -1;
        };

        $nameCol = $find('alternatif');
        $kodeCol = $find('kode');
        $cols = [];
        for ($i = 1; $i <= 6; $i++) {
            $cols[] = $find('c' . $i);
        }

        if ($nameCol < 0 || in_array(-1, $cols, true)) {
            throw new \RuntimeException('Kolom Alternatif dan C1–C6 tidak lengkap.');
        }
        if (str_contains($header[$cols[5]] ?? '', 'usd')) {
            throw new \RuntimeException('Kolom C6 harus berisi harga dalam Rupiah, bukan USD.');
        }

        $out = [];
        $skip = 0;
        foreach (array_slice($rows, 1) as $row) {
            $name = trim((string) ($row[$nameCol] ?? ''));
            $x = [];
            $valid = $name !== '';
            foreach ($cols as $j => $colIdx) {
                $num = $this->toNumber($row[$colIdx] ?? '', $j);
                if (is_nan($num) || $num <= 0) {
                    $valid = false;
                }
                $x[] = $num;
            }

            if (!$valid) {
                if ($name !== '') {
                    $skip++;
                }
                continue;
            }

            $kode = ($kodeCol >= 0 && trim((string) ($row[$kodeCol] ?? '')) !== '')
                ? trim((string) $row[$kodeCol])
                : 'A' . (count($out) + 1);

            $out[] = [
                'kode' => $kode,
                'nama' => $name,
                'x' => $x,
            ];
        }

        if (count($out) < 2) {
            throw new \RuntimeException('Minimal 2 baris data valid diperlukan.');
        }

        return ['out' => $out, 'skip' => $skip];
    }
}
