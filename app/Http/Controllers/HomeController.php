<?php

namespace App\Http\Controllers;

use App\Models\Calculator;

class HomeController extends Controller
{
    public function index()
    {
        $calculators = Calculator::active()->ordered()->get();

        return view('home', compact('calculators'));
    }
}
