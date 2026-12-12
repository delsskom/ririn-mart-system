<?php

namespace App\Http\Controllers;

class ComparisonController extends Controller
{
    public function index()
    {
        // Data hasil pengujian FP-Growth
        $fpGrowth = session('comparison_results.fp_growth', []);

        // Data hasil pengujian Apriori
        $apriori = session('comparison_results.apriori', []);

        return view('comparison', [
            'fpGrowth' => $fpGrowth,
            'apriori' => $apriori,
        ]);
    }
}
