<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Public quote builder (mirrors print/react QuotePage).
 * Inline estimator + cart items + contact form. Navbar + footer layout.
 */
class QuoteController extends Controller
{
    public function index(): View
    {
        return view('pages.public.quote', ['pageTitle' => __('Orçamento')]);
    }
}
