<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IngredientController extends Controller
{
    public function index(): View
    {
        $ingredients = Ingredient::withCount('stockIns')
            ->orderBy('name')
            ->get();
        $lowStockIngredients = Ingredient::whereColumn('current_stock', '<=', 'min_stock')
            ->orderBy('name')
            ->get();

        return view('ingredients.index', compact('ingredients', 'lowStockIngredients'));
    }

    public function create(): View
    {
        return view('ingredients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:30'],
            'current_stock' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'min_stock' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
        ], [
            'name.required' => 'Nama bahan baku wajib diisi.',
            'unit.required' => 'Satuan wajib diisi (contoh: gram, ml, pcs).',
            'current_stock.numeric' => 'Stok awal harus berupa angka.',
            'current_stock.min' => 'Stok awal tidak boleh negatif.',
            'min_stock.numeric' => 'Batas minimum stok harus berupa angka.',
            'min_stock.min' => 'Batas minimum stok tidak boleh negatif.',
        ]);

        Ingredient::create([
            'name' => trim($validated['name']),
            'unit' => trim($validated['unit']),
            'current_stock' => $validated['current_stock'] ?? 0,
            'min_stock' => $validated['min_stock'] ?? 0,
        ]);

        return redirect()
            ->route('ingredients.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(Ingredient $ingredient): View
    {
        return view('ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:30'],
            'current_stock' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'min_stock' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
        ], [
            'name.required' => 'Nama bahan baku wajib diisi.',
            'unit.required' => 'Satuan wajib diisi.',
            'current_stock.required' => 'Stok saat ini wajib diisi.',
            'current_stock.numeric' => 'Stok harus berupa angka.',
            'current_stock.min' => 'Stok tidak boleh negatif.',
            'min_stock.numeric' => 'Batas minimum stok harus berupa angka.',
            'min_stock.min' => 'Batas minimum stok tidak boleh negatif.',
        ]);

        $ingredient->update([
            'name' => trim($validated['name']),
            'unit' => trim($validated['unit']),
            'current_stock' => $validated['current_stock'],
            'min_stock' => $validated['min_stock'] ?? 0,
        ]);

        return redirect()
            ->route('ingredients.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        $ingredient->delete();

        return redirect()
            ->route('ingredients.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }
}
