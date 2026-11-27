<?php

namespace App\Http\Controllers;

use App\Support\PrData;
use Illuminate\View\View;

/**
 * Public storefront (mirrors print/react src/pages/public).
 * Navbar + footer layout. No auth required.
 */
class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.public.home', ['pageTitle' => null]);
    }

    public function products(): View
    {
        return view('pages.public.products', ['pageTitle' => __('Produtos')]);
    }

    public function product(string $slug): View
    {
        $product = PrData::findProduct($slug);

        abort_if($product === null, 404);

        return view('pages.public.product', [
            'pageTitle' => $product['name'],
            'slug' => $slug,
            'product' => $product,
        ]);
    }

    public function myOrders(): View
    {
        return view('pages.public.my-orders', ['pageTitle' => __('Meus pedidos')]);
    }

    public function about(): View
    {
        return view('pages.public.about', ['pageTitle' => __('Sobre')]);
    }

    public function contact(): View
    {
        return view('pages.public.contact', ['pageTitle' => __('Contato')]);
    }
}
