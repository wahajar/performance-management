<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class DashboardController extends Controller
{
    public function index()
    {
        $top = Employee::ranked()->take(3)->get()->values();

        // Positions 1, 2, 3 (null when fewer than 3 employees exist)
        $podium = [
            1 => $top->get(0),
            2 => $top->get(1),
            3 => $top->get(2),
        ];

        return view('dashboard', compact('podium'));
    }
}
