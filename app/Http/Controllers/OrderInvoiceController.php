<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OrderInvoiceController extends Controller
{
    public function __invoke(Order $order)
    {
        $order->load(['table', 'orderItems.menuItem']);
        $settings = Setting::s();

        $pdf = Pdf::loadView('invoices.order', [
            'order' => $order,
            'settings' => $settings,
        ]);

        return $pdf->stream("invoice-order-{$order->id}.pdf");
    }
}
