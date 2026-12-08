<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('name')->get(['id', 'name', 'slug']);

        $products = Product::available()
            ->with('category:id,name')
            ->orderBy('name')
            ->get()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'category_name' => $product->category?->name ?? '-',
                'name' => $product->name,
                'price' => (float) $product->price,
                'image_url' => $product->image_url,
            ])
            ->values();

        return view('pos.index', compact('categories', 'products'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', Rule::in(['cash', 'qris'])],
            'cash_received' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ], [
            'items.required' => 'Keranjang pesanan tidak boleh kosong.',
            'items.min' => 'Minimal harus ada 1 item di keranjang.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran harus Tunai atau QRIS.',
        ]);

        $order = DB::transaction(function () use ($request, $validated): Order {
            $productIds = collect($validated['items'])->pluck('product_id')->unique()->values();
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            $orderItemsPayload = [];
            $totalAmount = 0.0;

            foreach ($validated['items'] as $index => $item) {
                $product = $products->get($item['product_id']);

                if (! $product || ! $product->is_available) {
                    throw ValidationException::withMessages([
                        "items.{$index}.product_id" => $product
                            ? "Menu \"{$product->name}\" saat ini sedang Habis dan tidak dapat dipesan."
                            : 'Produk tidak ditemukan.',
                    ]);
                }

                $quantity = (int) $item['quantity'];
                $unitPrice = round((float) $product->price, 2);
                $subtotal = round($unitPrice * $quantity, 2);
                $totalAmount = round($totalAmount + $subtotal, 2);

                $orderItemsPayload[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                    'notes' => isset($item['notes']) && trim((string) $item['notes']) !== ''
                        ? trim((string) $item['notes'])
                        : null,
                ];
            }

            $paymentMethod = $validated['payment_method'];

            if ($paymentMethod === 'cash') {
                if (! isset($validated['cash_received']) || $validated['cash_received'] === null) {
                    throw ValidationException::withMessages([
                        'cash_received' => 'Nominal uang diterima wajib diisi untuk pembayaran tunai.',
                    ]);
                }

                $cashReceived = round((float) $validated['cash_received'], 2);

                if ($cashReceived < $totalAmount) {
                    throw ValidationException::withMessages([
                        'cash_received' => 'Nominal uang diterima kurang dari total belanja.',
                    ]);
                }

                $changeAmount = round($cashReceived - $totalAmount, 2);
            } else {
                // QRIS: cash_received diset otomatis sama dengan total_amount dan change_amount = 0
                $cashReceived = $totalAmount;
                $changeAmount = 0.0;
            }

            $invoiceNumber = $this->generateInvoiceNumber();

            $order = Order::create([
                'user_id' => $request->user()->id,
                'invoice_number' => $invoiceNumber,
                'customer_name' => isset($validated['customer_name']) && trim((string) $validated['customer_name']) !== ''
                    ? trim((string) $validated['customer_name'])
                    : null,
                'total_amount' => $totalAmount,
                'payment_method' => $paymentMethod,
                'cash_received' => $cashReceived,
                'change_amount' => $changeAmount,
            ]);

            $order->items()->createMany($orderItemsPayload);

            return $order->load(['items.product:id,name', 'user:id,name']);
        });

        return response()->json([
            'message' => 'Transaksi berhasil disimpan.',
            'order' => [
                'id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'customer_name' => $order->customer_name,
                'cashier_name' => $order->user?->name ?? 'Owner',
                'payment_method' => $order->payment_method,
                'payment_method_label' => $order->payment_method === 'cash' ? 'Tunai' : 'QRIS',
                'total_amount' => (float) $order->total_amount,
                'cash_received' => (float) $order->cash_received,
                'change_amount' => (float) $order->change_amount,
                'created_at' => $order->created_at->format('d M Y, H:i'),
                'items' => $order->items->map(fn ($item) => [
                    'product_name' => $item->product?->name ?? 'Menu',
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'subtotal' => (float) $item->subtotal,
                    'notes' => $item->notes,
                ])->values(),
            ],
        ], 201);
    }

    private function generateInvoiceNumber(): string
    {
        $datePrefix = now()->format('Ymd');
        $prefix = "INV-{$datePrefix}-";

        $lastOrder = Order::where('invoice_number', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->orderByDesc('invoice_number')
            ->first();

        $nextSequence = 1;
        if ($lastOrder) {
            $lastSeq = (int) substr($lastOrder->invoice_number, strlen($prefix));
            $nextSequence = $lastSeq + 1;
        }

        return $prefix.str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }
}
