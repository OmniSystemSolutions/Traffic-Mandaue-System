<?php

namespace App\Http\Controllers;

use App\Models\Violation;
use Illuminate\Http\Request;

class ViolationController extends Controller
{
    public function index()
    {
        $violations = Violation::orderBy('name')->paginate(15);
        return view('violations.index', compact('violations'));
    }

    public function create()
    {
        return view('violations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'towed_fee'     => 'nullable|numeric|min:0',
            'accident_fee'  => 'nullable|numeric|min:0',
            'is_checklist'  => 'nullable|boolean',
            'is_towed'      => 'nullable|boolean',
            'is_accident'   => 'nullable|boolean',
        ]);

        // Handle checkboxes
        $data['is_checklist'] = $request->has('is_checklist');
        $data['is_towed']     = $request->has('is_towed');
        $data['is_accident']  = $request->has('is_accident');

        Violation::create($data);

        return redirect()->route('violations.index')->with('success', 'Violation created.');
    }

    public function edit($id)
    {
        $violation = Violation::findOrFail($id);
        return view('violations.edit', compact('violation'));
    }

    public function update(Request $request, $id)
    {
        $violation = Violation::findOrFail($id);

        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'towed_fee'     => 'nullable|numeric|min:0',
            'accident_fee'  => 'nullable|numeric|min:0',
            'is_checklist'  => 'nullable|boolean',
            'is_towed'      => 'nullable|boolean',
            'is_accident'   => 'nullable|boolean',
        ]);

        // Handle checkboxes
        $data['is_checklist'] = $request->has('is_checklist');
        $data['is_towed']     = $request->has('is_towed');
        $data['is_accident']  = $request->has('is_accident');

        $violation->update($data);

        return redirect()->route('violations.index')->with('success', 'Violation updated.');
    }

    public function destroy($id)
    {
        $violation = Violation::findOrFail($id);
        $violation->delete();
        return redirect()->route('violations.index')->with('success', 'Violation deleted.');
    }

    public function toggleChecklist(Request $request, Violation $violation)
    {
        $request->validate([
            'is_checklist' => 'required|boolean',
        ]);

        $violation->update([
            'is_checklist' => $request->is_checklist,
        ]);

        return response()->json(['success' => true]);
    }
}
