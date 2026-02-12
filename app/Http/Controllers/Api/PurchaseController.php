<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    // CREATE
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $purchase = Purchase::create([
                'supplier_id' => $request->supplier_id,
                'date' => now()
            ]);

            foreach ($request->items as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'price' => $item['price']
                ]);

                // update stock
                $product = Product::find($item['product_id']);
                $product->stock += $item['qty'];
                $product->save();
            }

            DB::commit();

            return response()->json([
                'message' => 'Purchase created',
                'purchase_id' => $purchase->id
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // GET ALL PURCHASES
    public function index()
    {
        $purchases = Purchase::with('items.product')->latest()->get();

        return response()->json($purchases);
    }

    // GET SINGLE PURCHASE
    public function show($id)
    {
        $purchase = Purchase::with('items.product')->find($id);

        if (!$purchase) {
            return response()->json([
                'message' => 'Purchase not found'
            ], 404);
        }

        return response()->json($purchase);
    }

    // DELETE PURCHASE
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $purchase = Purchase::with('items')->find($id);

            if (!$purchase) {
                return response()->json([
                    'message' => 'Purchase not found'
                ], 404);
            }

            // kurangi stok
            foreach ($purchase->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->stock -= $item->qty;
                    $product->save();
                }
            }

            // hapus items
            PurchaseItem::where('purchase_id', $id)->delete();

            // hapus purchase
            $purchase->delete();

            DB::commit();

            return response()->json([
                'message' => 'Purchase deleted'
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
