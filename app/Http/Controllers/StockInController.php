<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockIn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockInController extends Controller
{
    public function index(Request $request): View
    {
        $ingredients = Ingredient::orderBy('name')->get();
        $selectedIngredientId = $request->integer('ingredient_id') ?: null;

        $stockIns = StockIn::with('ingredient')
            ->orderByDesc('purchase_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('stock-ins.index', compact('ingredients', 'stockIns', 'selectedIngredientId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'purchase_cost' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'ingredient_id.required' => 'Bahan baku wajib dipilih.',
            'ingredient_id.exists' => 'Bahan baku tidak ditemukan.',
            'quantity.required' => 'Jumlah stok masuk wajib diisi.',
            'quantity.gt' => 'Jumlah stok masuk harus lebih dari 0.',
            'purchase_cost.required' => 'Biaya belanja wajib diisi.',
            'purchase_cost.min' => 'Biaya belanja tidak boleh negatif.',
            'purchase_date.required' => 'Tanggal belanja wajib diisi.',
            'purchase_date.date' => 'Format tanggal belanja tidak valid.',
        ]);

        $ingredientName = '';
        $unit = '';

        DB::transaction(function () use ($validated, &$ingredientName, &$unit): void {
            $ingredient = Ingredient::lockForUpdate()->findOrFail($validated['ingredient_id']);

            StockIn::create([
                'ingredient_id' => $ingredient->id,
                'quantity' => $validated['quantity'],
                'purchase_cost' => $validated['purchase_cost'],
                'purchase_date' => $validated['purchase_date'],
                'notes' => isset($validated['notes']) ? trim($validated['notes']) : null,
            ]);

            $ingredient->increment('current_stock', $validated['quantity']);

            $ingredientName = $ingredient->name;
            $unit = $ingredient->unit;
        });

        $qtyFormatted = rtrim(rtrim(number_format((float) $validated['quantity'], 2, ',', '.'), '0'), ',');

        return redirect()
            ->route('stock-ins.index')
            ->with('success', "Stok masuk {$qtyFormatted} {$unit} untuk \"{$ingredientName}\" berhasil dicatat dan stok diperbarui.");
    }
}
