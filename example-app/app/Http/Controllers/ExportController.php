<?php

namespace App\Http\Controllers;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function export($format)
    {
        $produks  = Produk::orderBy('created_at', 'desc')->get();
        $filename = 'produk_' . now()->format('Ymd_His');

        if ($format === 'csv') {
            $headers = [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename={$filename}.csv",
            ];
            $callback = function () use ($produks) {
                $out = fopen('php://output', 'w');
                fputs($out, "\xEF\xBB\xBF"); // BOM UTF-8
                fputcsv($out, ['ID Produk', 'Nama Produk', 'Deskripsi', 'Harga', 'Stok', 'Tanggal Dibuat', 'Tanggal Diperbarui']);
                foreach ($produks as $p) {
                    fputcsv($out, [
                        $p->id_produk,
                        $p->nama_produk,
                        $p->deskripsi_produk,
                        $p->harga,
                        $p->stok,
                        $p->created_at,
                        $p->updated_at,
                    ]);
                }
                fclose($out);
            };
            return response()->stream($callback, 200, $headers);
        }

        if ($format === 'excel') {
            // Buat file Excel manual dengan XML format sederhana
            // Atau gunakan Maatwebsite\Excel jika sudah install
            $headers = [
                'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
                'Content-Disposition' => "attachment; filename={$filename}.xls",
            ];
            $callback = function () use ($produks) {
                $out = fopen('php://output', 'w');
                fputs($out, "\xEF\xBB\xBF");
                fputcsv($out, ['ID Produk', 'Nama Produk', 'Deskripsi', 'Harga', 'Stok', 'Tanggal Dibuat', 'Tanggal Diperbarui'], "\t");
                foreach ($produks as $p) {
                    fputcsv($out, [$p->id_produk, $p->nama_produk, $p->deskripsi_produk, $p->harga, $p->stok, $p->created_at, $p->updated_at], "\t");
                }
                fclose($out);
            };
            return response()->stream($callback, 200, $headers);
        }

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('produk.export-pdf', compact('produks'))
                      ->setPaper('a4', 'landscape');
            return $pdf->download("{$filename}.pdf");
        }

        abort(404, 'Format tidak didukung');
    }
    //
}
