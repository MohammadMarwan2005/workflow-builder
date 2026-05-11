<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkflowController extends Controller
{
    public function index()
    {
        return Workflow::query()
            ->select('id', 'name', 'updated_at')
            ->orderByDesc('updated_at')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255', 'unique:workflows,name'],
            'nodes' => ['present', 'array'],
            'edges' => ['present', 'array'],
        ]);

        return response()->json(Workflow::create($data), 201);
    }

    public function show(Workflow $workflow)
    {
        return $workflow;
    }

    public function showByName(string $name)
    {
        $workflow = Workflow::where('name', $name)->firstOrFail();
        return $workflow;
    }

    public function update(Request $request, Workflow $workflow)
    {
        $data = $request->validate([
            'name'  => ['sometimes', 'string', 'max:255', Rule::unique('workflows', 'name')->ignore($workflow->id)],
            'nodes' => ['sometimes', 'array'],
            'edges' => ['sometimes', 'array'],
        ]);

        $workflow->update($data);
        return $workflow;
    }

    public function destroy(Workflow $workflow)
    {
        $workflow->delete();
        return response()->noContent();
    }
}
