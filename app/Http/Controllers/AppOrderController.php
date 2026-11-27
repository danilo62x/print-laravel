<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Orders management page (mirrors print/react OrdersPage).
 * DataTable + filters + order detail drawer. Auth-gated.
 */
class AppOrderController extends Controller
{
    public function index(): View
    {
        return view('pages.app.orders', ['pageTitle' => 'Pedidos']);
    }
}
