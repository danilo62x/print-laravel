<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Authenticated management area (mirrors print/react src/pages/app).
 * Sidebar + topbar layout, gated by the auth.mock middleware.
 */
class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Dashboard']);
    }

    public function production(): View
    {
        return view('pages.app.production', ['pageTitle' => 'Produção']);
    }

    public function quotes(): View
    {
        return view('pages.app.quotes', ['pageTitle' => 'Orçamentos']);
    }

    public function products(): View
    {
        return view('pages.app.products', ['pageTitle' => 'Produtos']);
    }

    public function clients(): View
    {
        return view('pages.app.clients', ['pageTitle' => 'Clientes']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
