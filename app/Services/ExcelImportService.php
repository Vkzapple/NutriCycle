<?php

namespace App\Services;

use App\Models\FoodDonation;
use App\Models\Recipient;
use App\Models\Restaurant;
use App\Models\DistributionResult;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelImportService
{
    /**
     * @param  UploadedFile 
     * @param  string       
     * @param  bool      
     */
    public function import(UploadedFile $file, string $type = 'donations', bool $replaceAll = false): array
    {
        $spreadsheet = IOFactory::load($file->getPathname());
        $imported = 0; $skipped = 0; $errors = [];
        $seen     = [];

        $firstSheet = $spreadsheet->getSheet(0);
        $firstRows  = $firstSheet->toArray(null, true, true, false);
        $isWawancara = $this->detectWawancaraFormat($firstRows);

        DB::transaction(function () use (
            $spreadsheet, $firstSheet, $firstRows, $replaceAll,
            $isWawancara, $type, &$imported, &$skipped, &$errors, &$seen
        ) {
            if ($replaceAll) {
                if ($type === 'donations') {
                    DistributionResult::query()->delete();
                    FoodDonation::query()->delete();
                } else {
                    Recipient::query()->delete();
                }
            }

            if ($type === 'recipients') {
                $this->importRecipients($firstSheet, $isWawancara, $seen, $imported, $skipped, $errors);
                return;
            }

            if ($isWawancara) {
                for ($si = 0; $si < $spreadsheet->getSheetCount(); $si++) {
                    $rows   = $spreadsheet->getSheet($si)->toArray(null, true, true, false);
                    $parsed = $this->parseWawancaraDonasi($rows);
                    foreach ($parsed as $data) {
                        if (in_array($data['name'], $seen)) { $skipped++; continue; }
                        $seen[] = $data['name'];
                        $this->createDonationWithRestaurant($data);
                        $imported++;
                    }
                }
            } else {
                $this->importDonationsTable($firstSheet, $seen, $imported, $skipped);
            }
        });

        return compact('imported', 'skipped', 'errors');
    }


    private function importRecipients($sheet, bool $isWawancara, array &$seen, int &$imported, int &$skipped, array &$errors): void
    {
        $rows      = $sheet->toArray(null, true, true, true);
        $colMap    = $this->recipientColumnMap();
        $headerIdx = null;
        $colKeys   = [];

        foreach ($rows as $idx => $row) {
            $keys = $this->mapColumns($row, $colMap);
            if (isset($keys['name'])) {
                $headerIdx = $idx;
                $colKeys   = $keys;
                break;
            }
        }

        if (!$headerIdx) {
            $errors[] = 'Format header tabel penerima tidak dikenali.';
            return;
        }

        foreach ($rows as $rowNum => $row) {
            if ($rowNum <= $headerIdx) continue;
            $data = $this->extractRow($row, $colKeys, 'recipient');
            if (empty($data['name'])) { $skipped++; continue; }
            Recipient::create($data);
            $imported++;
        }
    }


    private function importDonationsTable($sheet, array &$seen, int &$imported, int &$skipped): void
    {
        $rows      = $sheet->toArray(null, true, true, true);
        $colMap    = $this->donationColumnMap();
        $headerIdx = null;
        $colKeys   = [];

        foreach ($rows as $idx => $row) {
            $keys = $this->mapColumns($row, $colMap);
            if (isset($keys['name']) && isset($keys['jumlah_makanan'])) {
                $headerIdx = $idx;
                $colKeys   = $keys;
                break;
            }
        }

        if (!$headerIdx) return;

        foreach ($rows as $rowNum => $row) {
            if ($rowNum <= $headerIdx) continue;
            $data = $this->extractRow($row, $colKeys, 'donation');
            if (empty($data['name'])) { $skipped++; continue; }
            if (in_array($data['name'], $seen)) { $skipped++; continue; }
            $seen[] = $data['name'];
            $this->createDonationWithRestaurant($data);
            $imported++;
        }
    }

    private function parseWawancaraDonasi(array $rows): array
    {
        $results = [];
        $i       = 0;
        $total   = count($rows);

        while ($i < $total) {
            $col0 = trim((string) ($rows[$i][0] ?? ''));
            $col1 = $rows[$i][1] ?? null;

            $isName = $col0 !== ''
                && $col1 === null
                && strtolower($col0) !== 'pertanyaan'
                && !str_contains(strtolower($col0), 'berapa')
                && !str_contains(strtolower($col0), 'apa')
                && strlen($col0) > 2;

            if ($isName) {
                $name    = $col0;
                $answers = ['makanan' => '', 'jumlah' => '', 'kadaluarsa' => '', 'jenis' => ''];

                $j = $i + 1;
                while ($j < $total) {
                    $q = strtolower(trim((string) ($rows[$j][0] ?? '')));
                    $a = trim((string) ($rows[$j][1] ?? ''));

                    if (str_contains($q, 'nama makanan') || str_contains($q, 'jenis makanan'))
                        $answers['jenis']      = $a;
                    elseif (str_contains($q, 'jumlah'))
                        $answers['jumlah']     = $a;
                    elseif (str_contains($q, 'kadaluarsa') || str_contains($q, 'expired'))
                        $answers['kadaluarsa'] = $a;

                    $j++;

                    if ($j < $total) {
                        $nextCol0 = trim((string) ($rows[$j][0] ?? ''));
                        $nextCol1 = $rows[$j][1] ?? null;
                        $isNext   = $nextCol0 !== ''
                            && $nextCol1 === null
                            && strtolower($nextCol0) !== 'pertanyaan';
                        if ($isNext) break;
                    }
                }

                $results[] = [
                    'restaurant_name'  => $name,
                    'name'             => ($answers['jenis'] ?: 'Makanan') . ' dari ' . $name,
                    'jenis_makanan'    => $answers['jenis'] ?: null,
                    'jumlah_makanan'   => $this->parseJumlah($answers['jumlah']),
                    'waktu_kadaluarsa' => $this->parseKadaluarsa($answers['kadaluarsa']),
                    'status'           => 'tersedia',
                ];

                $i = $j;
                continue;
            }
            $i++;
        }
        return $results;
    }

    private function createDonationWithRestaurant(array $data): void
    {
        $restaurantName = $data['restaurant_name'] ?? 'Restoran Umum';
        unset($data['restaurant_name']);

        $restaurant = Restaurant::firstOrCreate(
            ['name' => $restaurantName],
            ['name' => $restaurantName, 'status' => 'aktif']
        );

        FoodDonation::create(array_merge($data, ['restaurant_id' => $restaurant->id]));
    }

    private function parseJumlah(string $raw): float
    {
        $t = strtolower($raw);
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*kg/', $t, $m))  return (float) str_replace(',', '.', $m[1]);
        if (preg_match('/(\d+)\s*porsi/', $t, $m))           return round((int) $m[1] * 0.4, 2); // ~400gr per porsi
        if (preg_match('/(\d+(?:[.,]\d+)?)/', $t, $m))       return (float) str_replace(',', '.', $m[1]);
        return 5.0; // default 5kg
    }

    private function parseKadaluarsa(string $raw): int
    {
        $t = strtolower($raw);
        if (str_contains($t, 'hari'))                          return 24;
        if (str_contains($t, 'malam') || str_contains($t, '1 malam')) return 12;
        if (preg_match('/(\d+)\s*jam/', $t, $m))               return (int) $m[1];
        if (preg_match('/(\d+)/', $t, $m))                     return (int) $m[1];
        return 8; // default 8 jam
    }

    private function donationColumnMap(): array
    {
        return [
            'nama donasi'      => 'name',
            'nama makanan'     => 'name',
            'nama'             => 'name',
            'restoran'         => 'restaurant_name',
            'nama restoran'    => 'restaurant_name',
            'jenis makanan'    => 'jenis_makanan',
            'jenis'            => 'jenis_makanan',
            'jumlah makanan'   => 'jumlah_makanan',
            'jumlah (kg)'      => 'jumlah_makanan',
            'jumlah'           => 'jumlah_makanan',
            'kadaluarsa (jam)' => 'waktu_kadaluarsa',
            'waktu kadaluarsa' => 'waktu_kadaluarsa',
            'kadaluarsa'       => 'waktu_kadaluarsa',
        ];
    }

    private function recipientColumnMap(): array
    {
        return [
            'nama penerima'    => 'name',
            'nama'             => 'name',
            'pic'              => 'pic_name',
            'penanggung jawab' => 'pic_name',
            'telepon'          => 'phone',
            'no hp'            => 'phone',
            'alamat'           => 'address',
            'latitude'         => 'latitude',
            'longitude'        => 'longitude',
            'jenis penerima'   => 'jenis_penerima',
            'jenis'            => 'jenis_penerima',
            'urgensi'          => 'urgensi_penerima',
            'kapasitas'        => 'kapasitas',
            'jumlah jiwa'      => 'jumlah_penerima',
        ];
    }

    private function detectWawancaraFormat(array $rows): bool
    {
        foreach (array_slice($rows, 0, 5) as $row) {
            $col0 = strtolower(trim((string) ($row[0] ?? '')));
            $col1 = strtolower(trim((string) ($row[1] ?? '')));
            if ($col0 === 'pertanyaan' && $col1 === 'jawaban') return true;
            if (str_contains($col0, 'berapa') || str_contains($col0, 'apa jenis')) return true;
        }
        return false;
    }

    protected function mapColumns(array $row, array $colMap): array
    {
        $map = [];
        foreach ($row as $col => $header) {
            if (!$header) continue;
            $norm = strtolower(trim((string) $header));
            if (isset($colMap[$norm])) $map[$colMap[$norm]] = $col;
        }
        return $map;
    }

    protected function extractRow(array $row, array $keys, string $type): array
    {
        $donationNumeric  = ['jumlah_makanan', 'waktu_kadaluarsa'];
        $recipientNumeric = ['latitude', 'longitude', 'urgensi_penerima', 'kapasitas', 'jumlah_penerima'];

        $data = [];
        foreach ($keys as $field => $col) {
            $val = $row[$col] ?? null;
            if ($val === null || $val === '') continue;

            $numericFields = $type === 'donation' ? $donationNumeric : $recipientNumeric;
            $data[$field] = in_array($field, $numericFields) ? (float) $val : (string) $val;
        }
        return $data;
    }
}