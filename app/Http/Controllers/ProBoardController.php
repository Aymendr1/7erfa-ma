<?php

namespace App\Http\Controllers;

class ProBoardController extends Controller
{
    public function index()
    {
        return view()->exists('pro.board')
            ? view('pro.board')
            : response('Pro board page',200);
}
}