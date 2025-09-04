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
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_checklist' => 'nullable|boolean',
        ]);

        // If checkbox is unchecked, it won't be in $data → set default false
        $data['is_checklist'] = $request->has('is_checklist');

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
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_checklist' => 'nullable|boolean',
        ]);

        $data['is_checklist'] = $request->has('is_checklist');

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
