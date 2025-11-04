<?php

// app/Http/Controllers/Artisan/PricingController.php
namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;

class PricingController extends Controller
{
    public function index()
    {
        // The view reads prices from config('plans') and bank info from config('virement')
        return view('artisan.payments.pricing');
    }
}
