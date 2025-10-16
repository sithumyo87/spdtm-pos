<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IngredientUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IngredientUnitController extends Controller
{
    public function index()
    {
        $units = IngredientUnit::orderByDesc('id')->paginate(10);
        return view('admin.ingredient-units.index', compact('units'));
    }

    public function create()
    {
        return view('admin.ingredient-units.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::guard('admin')->id();

        IngredientUnit::create($validated);

        return redirect()->route('ingredient-units.index')->with('msg', 'Unit created successfully');
    }

    public function edit(IngredientUnit $ingredient_unit)
    {
        return view('admin.ingredient-units.edit', ['unit' => $ingredient_unit]);
    }

    public function update(Request $request, IngredientUnit $ingredient_unit)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::guard('admin')->id();

        $ingredient_unit->update($validated);

        return redirect()->route('ingredient-units.index')->with('msg', 'Unit updated successfully');
    }

    public function destroy(IngredientUnit $ingredient_unit)
    {
        $ingredient_unit->delete();
        return redirect()->route('ingredient-units.index')->with('msg', 'Unit deleted successfully');
    }
}


