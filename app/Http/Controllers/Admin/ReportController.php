<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // ================= LAPORAN =================
    public function index(Request $request)
    {
        $query = Order::with([
                    'user',
                    'payment',
                    'items.product.category'
                ])
                ->whereIn('status', [
                    'paid',
                    'selesai'
                ]);

        // FILTER BULAN
        if ($request->month) {

            $query->whereMonth('created_at', $request->month);

        }

        // FILTER TAHUN
        if ($request->year) {

            $query->whereYear('created_at', $request->year);

        }

        $orders = $query->latest()->get();

        // TOTAL PENDAPATAN
        $total = $orders->sum('total_price');

        return view('admin.report.index', compact(
            'orders',
            'total'
        ));
    }



    // ================= DOWNLOAD PDF =================
    public function download(Request $request)
{
    $query = Order::with([
        'user',
        'payment',
        'items.product.category'
    ])
    ->whereIn('status', ['paid', 'selesai']);

    // FILTER BULAN
    if ($request->month) {
        $query->whereMonth('created_at', $request->month);
    }

    // FILTER TAHUN
    if ($request->year) {
        $query->whereYear('created_at', $request->year);
    }

    $orders = $query->latest()->get();

    $total = $orders->sum('total_price');

    $pdf = Pdf::loadView('admin.report.pdf', compact(
        'orders',
        'total'
    ));

    $pdf->setPaper('A4', 'landscape');

    return $pdf->download('laporan-missky-florist.pdf');
}

// ================= DOWNLOAD EXCEL =================
public function exportExcel(Request $request)
{
    $query = Order::with([
        'user',
        'payment',
        'items.product.category'
    ])
    ->whereIn('status', ['paid', 'selesai']);

    if ($request->month) {
        $query->whereMonth('created_at', $request->month);
    }

    if ($request->year) {
        $query->whereYear('created_at', $request->year);
    }

    $orders = $query->latest()->get();

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Header
    $sheet->setCellValue('A1', 'Invoice');
    $sheet->setCellValue('B1', 'Customer');
    $sheet->setCellValue('C1', 'Produk');
    $sheet->setCellValue('D1', 'Kategori');
    $sheet->setCellValue('E1', 'Qty');
    $sheet->setCellValue('F1', 'Request');
    $sheet->setCellValue('G1', 'Total');
    $sheet->setCellValue('H1', 'Metode Bayar');
    $sheet->setCellValue('I1', 'Status');
    $sheet->setCellValue('J1', 'Tanggal');

    $row = 2;

    foreach ($orders as $order) {

        foreach ($order->items as $item) {

            $sheet->setCellValue('A'.$row, $order->invoice);
            $sheet->setCellValue('B'.$row, $order->name);
            $sheet->setCellValue('C'.$row, $item->product->name ?? '-');
            $sheet->setCellValue('D'.$row, $item->product->category->name ?? '-');
            $sheet->setCellValue('E'.$row, $item->quantity);
            $sheet->setCellValue('F'.$row, $item->request ?? '-');
            $sheet->setCellValue('G'.$row, $item->price * $item->quantity);
            $sheet->setCellValue(
                'H'.$row,
                $order->payment->payment_method ?? '-'
            );
            $sheet->setCellValue('I'.$row, $order->status);
            $sheet->setCellValue(
                'J'.$row,
                $order->created_at->format('d-m-Y')
            );

            $row++;
        }
    }

    foreach (range('A', 'J') as $column) {
        $sheet->getColumnDimension($column)
              ->setAutoSize(true);
    }

    $writer = new Xlsx($spreadsheet);

    $filename =
        'laporan-missky-florist-' .
        now()->format('Y-m-d') .
        '.xlsx';

    return response()->streamDownload(
        function () use ($writer) {
            $writer->save('php://output');
        },
        $filename,
        [
            'Content-Type' =>
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ]
    );
}
}