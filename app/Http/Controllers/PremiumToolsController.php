<?php

namespace App\Http\Controllers;

class PremiumToolsController extends Controller
{
    public function index()
    {
        return view()->exists('premium.tools')
            ? view('premium.tools')
            : response('Premium tools page',200);
}
}