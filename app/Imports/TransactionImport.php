<?php

namespace App\Imports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class TransactionImport implements ToCollection, WithHeadingRow
{
    /**
     * Data transaksi yang berhasil dibaca dan divalidasi.
     */
    public array $rows = [];

    /**
     * Daftar kesalahan pada baris dataset.
     */
    public array $errors = [];

    /**
     * Membaca seluruh baris dataset.
     */
    public function collection(Collection $collection): void
    {
        foreach ($collection as $index => $row) {
            $row = $row->toArray();

            // Nomor baris Excel (header berada di baris pertama).
            $rowNumber = $index + 2;

            // Ambil data berdasarkan nama kolom.
            $invoice = trim((string) ($row['no_transaksi'] ?? ''));
            $product = trim((string) ($row['nama_item'] ?? ''));
            $dateValue = $row['tanggal'] ?? null;
            $quantityValue = $row['jumlah'] ?? null;

            // Lewati baris yang benar-benar kosong.
            if (
                $invoice === '' &&
                $product === '' &&
                ($dateValue === null || $dateValue === '') &&
                ($quantityValue === null || $quantityValue === '')
            ) {
                continue;
            }

            $rowErrors = [];

            // Validasi nomor transaksi.
            if ($invoice === '') {
                $rowErrors[] = 'Nomor transaksi kosong.';
            }

            // Validasi nama produk.
            if ($product === '') {
                $rowErrors[] = 'Nama produk kosong.';
            }

            // Validasi tanggal.
            $transactionDate = $this->parseDate($dateValue);

            if ($transactionDate === null) {
                $rowErrors[] = 'Tanggal transaksi tidak valid.';
            }

            // Validasi jumlah barang.
            if (
                !is_numeric($quantityValue) ||
                (float) $quantityValue <= 0 ||
                (float) $quantityValue != (int) $quantityValue
            ) {
                $rowErrors[] = 'Jumlah barang harus berupa bilangan bulat positif.';
            }

            // Simpan kesalahan jika ditemukan.
            if (!empty($rowErrors)) {
                $this->errors[] = [
                    'baris' => $rowNumber,
                    'kesalahan' => $rowErrors,
                ];

                continue;
            }

            // Simpan data yang sudah lolos validasi.
            $this->rows[] = [
                'invoice_number' => $invoice,
                'transaction_date' => $transactionDate,
                'product_name' => $product,
                'quantity' => (int) $quantityValue,
            ];
        }
    }

    /**
     * Mengubah tanggal Excel atau teks menjadi format Y-m-d.
     */
    private function parseDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            // Tanggal Excel biasanya disimpan sebagai angka serial.
            if (is_numeric($value) && $value > 0 && $value < 100000) {
                return ExcelDate::excelToDateTimeObject((float) $value)
                    ->format('Y-m-d');
            }

            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }
}
