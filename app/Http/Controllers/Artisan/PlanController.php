<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;

class PlanController extends Controller
{
    public function index()
    {
        // pricing cards page (inside artisan dashboard)
        return view('artisan.payments.pricing');
    }
}
