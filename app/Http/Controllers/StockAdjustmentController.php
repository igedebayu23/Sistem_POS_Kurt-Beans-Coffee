<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockAdjustment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockAdjustmentController extends Controller
{
    public function index(): View
    {
        $ingredients = Ingredient::orderBy('name')->get();
        $stockAdjustments = StockAdjustment::with('ingredient')
            ->orderByDesc('adjusted_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view('stock-adjustments.index', compact('ingredients', 'stockAdjustments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'type' => ['required', Rule::in(['waste', 'sales_use', 'internal_use'])],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'adjusted_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'ingredient_id.required' => 'Bahan baku wajib dipilih.',
            'ingredient_id.exists' => 'Bahan baku tidak ditemukan.',
            'type.required' => 'Jenis penyesuaian wajib dipilih.',
            'type.in' => 'Jenis penyesuaian tidak valid.',
            'quantity.gt' => 'Jumlah pengurangan harus lebih dari 0.',
            'adjusted_at.required' => 'Tanggal penyesuaian wajib diisi.',
        ]);

        DB::transaction(function () use ($validated): void {
            $ingredient = Ingredient::lockForUpdate()->findOrFail($validated['ingredient_id']);

            if ((float) $ingredient->current_stock < (float) $validated['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah pengurangan melebihi stok yang tersedia.',
                ]);
            }

            StockAdjustment::create([
                'ingredient_id' => $ingredient->id,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'adjusted_at' => $validated['adjusted_at'],
                'notes' => isset($validated['notes']) && trim($validated['notes']) !== ''
                    ? trim($validated['notes'])
                    : null,
            ]);

            $ingredient->decrement('current_stock', $validated['quantity']);
        });

        return redirect()
            ->route('stock-adjustments.index')
            ->with('success', 'Penyesuaian stok berhasil dicatat dan stok bahan baku diperbarui.');
    }
}
