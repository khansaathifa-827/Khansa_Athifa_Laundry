<?php

namespace App\Http\Controllers;
use App\Models\Paket;

class HomeController extends Controller
{
    public function index()
    {
        $pakets = Paket::with('outlet')->get();

        return view('visit.home', compact('pakets'));
    }
}
