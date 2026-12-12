<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnalysisController extends Controller
{
    public function index(Request $request)
    {
        $config = session('testing_config', []);

        $selectedAlgorithm = $request->query(
            'algorithm',
            $config['algorithm'] ?? 'fp_growth'
        );

        if (!in_array($selectedAlgorithm, ['fp_growth', 'apriori'])) {
            $selectedAlgorithm = 'fp_growth';
        }

        // Tempat mengambil hasil aturan asosiasi nantinya.
        $allResults = session('analysis_results', []);

        $rules = $allResults[$selectedAlgorithm] ?? [];

        return view('analysis', [
            'selectedAlgorithm' => $selectedAlgorithm,
            'rules' => $rules,
        ]);
    }
}
