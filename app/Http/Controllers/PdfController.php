<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    // Invoice PDF
   public function generatePdf($id)
{
    $order = Order::findOrFail($id);

    $data = [
        'title' => 'Invoice for Order #' . $order->id,
        'date' => now()->format('d M Y'),
        'order' => $order,
    ];

    $pdf = Pdf::loadView('backend.product.generate-product-pdf', $data);

    return $pdf->download('invoice-'.$order->id.'.pdf');
}


}
