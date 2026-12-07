<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductReportController extends Controller
{
    public function download()
    {
        $products = Product::latest()->get();

        $pdf = Pdf::loadView('admin.reports.products-pdf', compact('products'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-produk-hollow-march.pdf');
    }
}