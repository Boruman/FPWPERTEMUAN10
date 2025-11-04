<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;

class ProductsExport implements FromCollection, WithHeadings, WithEvents, ShouldAutoSize
{
    /**
     * Ambil data produk
     */
    public function collection()
    {
        return Product::select('id', 'product_name', 'unit', 'type', 'information', 'qty', 'producer')->get();
    }

    /**
     * Judul kolom tabel
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama Produk',
            'Unit',
            'Jenis',
            'Informasi',
            'Jumlah',
            'Produsen',
        ];
    }

    /**
     * Styling dan struktur sheet
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Sisipkan beberapa baris kosong di atas
                $sheet->insertNewRowBefore(1, 5);

                // ===== Header Utama =====
                $sheet->setCellValue('A1', 'PT. Gudang Syafiq');
                $sheet->setCellValue('A2', 'Rekap Mutasi Stok Bulanan');
                $sheet->mergeCells('A1:G1');
                $sheet->mergeCells('A2:G2');

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
                $sheet->getStyle('A1:A2')->getAlignment()->setHorizontal('center');

                // Spasi sebelum tabel
                $sheet->getRowDimension(3)->setRowHeight(10);

                // ===== Header Kolom =====
                $sheet->getStyle('A5:G5')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['argb' => 'FFD9EAF7'], // warna biru muda solid
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['argb' => 'FF000000'],
                        ],
                    ],
                ]);

                // ===== Border seluruh tabel =====
                $lastRow = $sheet->getHighestRow();
                $sheet->getStyle("A5:G{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['argb' => 'FFAAAAAA'],
                        ],
                    ],
                ]);

                // ===== Footer Tanggal =====
                $footerRow = $lastRow + 3;
                $sheet->setCellValue("A{$footerRow}", 'Karawang, ' . now()->format('d F Y'));
                $sheet->mergeCells("A{$footerRow}:G{$footerRow}");
                $sheet->getStyle("A{$footerRow}")
                    ->getAlignment()->setHorizontal('right')
                    ->setVertical('center');
                $sheet->getStyle("A{$footerRow}")->getFont()->setSize(11);

                // ===== Tanda Tangan Tengah =====
                $signatureRow = $footerRow + 3;
                $sheet->setCellValue("A{$signatureRow}", 'Mengetahui,');
                $sheet->mergeCells("A{$signatureRow}:G{$signatureRow}");
                $sheet->getStyle("A{$signatureRow}")
                    ->getAlignment()->setHorizontal('center')
                    ->setVertical('center');

                $sheet->setCellValue("A" . ($signatureRow + 1), 'Kepala Gudang');
                $sheet->mergeCells("A" . ($signatureRow + 1) . ":G" . ($signatureRow + 1));
                $sheet->getStyle("A" . ($signatureRow + 1))
                    ->getAlignment()->setHorizontal('center');

                // Spasi tanda tangan
                $sheet->setCellValue("A" . ($signatureRow + 5), "(___________________)");
                $sheet->mergeCells("A" . ($signatureRow + 5) . ":G" . ($signatureRow + 5));
                $sheet->getStyle("A" . ($signatureRow + 5))
                    ->getAlignment()->setHorizontal('center');

                $sheet->setCellValue("A" . ($signatureRow + 6), "NIP. ......................");
                $sheet->mergeCells("A" . ($signatureRow + 6) . ":G" . ($signatureRow + 6));
                $sheet->getStyle("A" . ($signatureRow + 6))
                    ->getAlignment()->setHorizontal('center');

                // ===== Rata Tengah Semua Bagian Tanda Tangan =====
                $sheet->getStyle("A{$signatureRow}:G" . ($signatureRow + 6))
                    ->getAlignment()->setHorizontal('center');
            },
        ];
    }
}
