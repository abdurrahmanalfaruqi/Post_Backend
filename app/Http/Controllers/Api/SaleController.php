<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    // CREATE SALE
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $items = $request->input('items', []);

            if (empty($items)) {
                return response()->json([
                    'message' => 'Items empty'
                ], 400);
            }

            $total = 0;

            $sale = Sale::create([
                'total' => 0
            ]);

            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stock not enough for {$product->name}");
                }

                $subtotal = $product->price * $item['qty'];
                $total += $subtotal;

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $subtotal
                ]);

                // kurangi stok
                $product->stock -= $item['qty'];
                $product->save();
            }

            $sale->total = $total;
            $sale->save();

            DB::commit();

            return response()->json([
                'message' => 'Sale success',
                'sale_id' => $sale->id,
                'total' => $total
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Sale failed',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    // GET ALL SALES
    public function index()
    {
        $sales = Sale::with('items.product')
            ->latest()
            ->get();

        return response()->json($sales);
    }

    // GET SINGLE SALE (DETAIL)
    public function show($id)
    {
        $sale = Sale::with('items.product')->find($id);

        if (!$sale) {
            return response()->json([
                'message' => 'Sale not found'
            ], 404);
        }

        return response()->json($sale);
    }
    
        public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $sale = Sale::with('items')->find($id);

            if (!$sale) {
                return response()->json([
                    'message' => 'Sale not found'
                ], 404);
            }

            // kembalikan stok produk
            foreach ($sale->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->stock += $item->qty;
                    $product->save();
                }
            }

            // hapus sale items
            SaleItem::where('sale_id', $id)->delete();

            // hapus sale
            $sale->delete();

            DB::commit();

            return response()->json([
                'message' => 'Sale deleted'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
