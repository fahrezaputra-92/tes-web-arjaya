<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SalesOrderController extends Controller
{
    public function index()
    {
        // data untuk list SO
        $salesOrders = SalesOrder::with('customer', 'items.product')
            ->latest()->paginate(10);

        // data untuk dropdown cust dan barang
        $customers = Customer::where('is_active', 1)->get();
        $products = Product::where('is_active', 1)->get();

        return view('sales_order.index', compact('salesOrders', 'customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',
            'quantity' => 'required|array|min:1',
            'quantity.*' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            // generate order_number format INV-YYMMDD-XXXX (XXXX random)
            $orderNumber = 'INV-' . date('ymd', strtotime($request->order_date)) . '-' . str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);

            $salesOrder = SalesOrder::create([
                'order_number' => $orderNumber,
                'customer_id' => $request->customer_id,
                'order_date' => $request->order_date,
                'total_amount' => 0
            ]);

            $grandTotal = 0;
            $productIds = $request->product_id;
            $quantities = $request->quantity;

            // looping data product
            for ($i = 0; $i < count($productIds); $i++) {
                $product = Product::lockForUpdate()->find($productIds[$i]);
                $qty = $quantities[$i];

                // validasi ulang stok
                if ($product->stock < $qty) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi (Sisa: {$product->stock}).");
                }

                $subtotal = $product->price * $qty;
                $grandTotal += $subtotal;

                // masukkan data item detail produk
                SalesOrderItem::create([
                    'sales_order_id' => $salesOrder->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $product->price,
                    'subtotal' => $subtotal
                ]);

                // itung decremen stock prodak
                $product->decrement('stock', $qty);
            }

            $salesOrder->update(['total_amount' => $grandTotal]);

            // masuk db
            DB::commit();

            Log::info('Sales Order berhasil dibuat! Nomor: ' . $orderNumber);
            
            return redirect()->route('sales-orders.index')->with('success', 'Sales Order berhasil dibuat! Nomor: ' . $orderNumber);
        } catch (\Exception $e) {
            DB::rollBack(); // batalkan semua aksi
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(SalesOrder $salesOrder)
    {
        try {
            DB::beginTransaction();

            // kembalikan stock
            foreach ($salesOrder->items as $item) {
                Product::where('id', $item->product_id)->increment('stock', $item->quantity);
            }

            // haus SO
            $salesOrder->delete();

            // masuk db
            DB::commit();

            Log::info('Sales Order berhasil dihapus! Nomor: ' . $salesOrder->order_number);

            return redirect()->route('sales-orders.index')->with('success', 'Sales Order berhasil dihapus! Nomor: ' . $salesOrder->order_number);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
