<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VisitorStat;
use Illuminate\Http\Request;

class VisitorStatController extends Controller
{
    public function store(Request $request)
    {
        // Cukup catat satu kunjungan untuk hari ini
        VisitorStat::create(['visit_date' => now()->toDateString()]);

        return response()->json(['message' => 'Visitor tracked.'], 201);
    }
}