<?php

namespace App\Http\Controllers;

use App\Models\Estimate;
use App\Services\EstimateReport;
use App\Services\EstimateService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EstimateController extends Controller
{
    public function index()
    {
        return Estimate::query()
            ->select('id', 'name', 'updated_at')
            ->orderByDesc('updated_at')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255', 'unique:estimates,name'],
            'inputs'  => ['required', 'array'],
            'results' => ['required', 'array'],
        ]);

        return response()->json(Estimate::create($data), 201);
    }

    public function show(Estimate $estimate)
    {
        return $estimate;
    }

    public function destroy(Estimate $estimate)
    {
        $estimate->delete();
        return response()->noContent();
    }

    public function compute(Request $request, EstimateService $estimates)
    {
        $request->validate([
            'inputs'        => ['required', 'array'],
            'inputs.method' => ['required', Rule::in(['fp', 'ucp', 'both'])],
        ]);

        return response()->json($estimates->compute($request->input('inputs')));
    }

    public function pdf(Request $request, EstimateService $estimates, EstimateReport $report)
    {
        $request->validate([
            'inputs'        => ['required', 'array'],
            'inputs.method' => ['required', Rule::in(['fp', 'ucp', 'both'])],
        ]);

        $inputs   = $request->input('inputs');
        $results  = $estimates->compute($inputs);
        $pdf      = $report->render($inputs, $results);
        $filename = 'estimate-' . now()->format('Y-m-d-His') . '.pdf';

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
