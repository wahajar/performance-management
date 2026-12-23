<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class PodiumController extends Controller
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


        return view('winners.index', compact('podium'));
    }
}
