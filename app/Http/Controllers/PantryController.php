<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PantryOrder;
use App\Models\PantryOrderItem;
use App\Models\PantryProduct;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class PantryController extends Controller
{
    public function Pantryindex(Request $request)
    {
        $products = PantryProduct::query();

        if ($request->filled('search')) {
            $products->where('product_name', 'like', '%' . $request->search . '%');
        }

        $pantryProducts = $products->paginate(10);
        return view('pantry.products.index', compact('pantryProducts'));
    }

    public function PantryCreate()
    {
        return view('pantry.products.create');
    }

    public function Pantrystore(Request $request)
    {
        $request->validate([
            'product_name' => 'required|max:255',
            'price'        => 'required|numeric',
            'stock_qty'    => 'required|numeric',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $image     = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/pantry-products'), $imageName);
        }

        PantryProduct::create([
            'product_name' => $request->product_name,
            'description'  => $request->description,
            'price'        => $request->price,
            'stock_qty'    => $request->stock_qty,
            'image'        => $imageName,
            'status'       => $request->status,
        ]);

        return redirect()->route('product.index')->with('success', 'Product Created Successfully');
    }

    public function Pantryedit($id)
    {
        $product = PantryProduct::findOrFail($id);
        return view('pantry.products.edit', compact('product'));
    }

    public function Pantryupdate(Request $request, $id)
    {
        $product   = PantryProduct::findOrFail($id);
        $imageName = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image && File::exists(public_path('uploads/pantry-products/' . $product->image))) {
                File::delete(public_path('uploads/pantry-products/' . $product->image));
            }

            $image     = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/pantry-products'), $imageName);
        }

        $product->update([
            'product_name' => $request->product_name,
            'description'  => $request->description,
            'price'        => $request->price,
            'stock_qty'    => $request->stock_qty,
            'image'        => $imageName,
            'status'       => $request->status,
        ]);

        return redirect()->route('product.index')->with('success', 'Product Updated Successfully');
    }

    public function Pantrydestroy($id)
    {
        $product = PantryProduct::findOrFail($id);
        if ($product->image && File::exists(public_path('uploads/pantry-products/' . $product->image))) {
            File::delete(public_path('uploads/pantry-products/' . $product->image));
        }

        $product->delete();
        return back()->with('success', 'Product Deleted Successfully');
    }

    // public function OrderIndex(Request $request)
    // {
    //     $orders = PantryOrder::with('customer')->latest();
    //     if ($request->filled('search')) {
    //         $search = $request->search;
    //         $orders->where(function ($q) use ($search) {
    //             $q->where('order_no', 'like', "%{$search}%")
    //                 ->orWhereHas('customer', function ($customer) use ($search) {
    //                     $customer->where('name', 'like', "%{$search}%")
    //                         ->orWhere('mobile', 'like', "%{$search}%");

    //                 });
    //         });
    //     }
    //     $orders = $orders->paginate(10);
    //     return view('pantry.orders.index', compact('orders'));
    // }
    
    public function OrderIndex(Request $request)
    {
        $orders = PantryOrder::with('customer');
        if ($request->filled('search')) {
            $search = trim($request->search);
            $orders->where(function ($query) use ($search) {
                $query->where('order_no', 'LIKE', "%{$search}%")
                      ->orWhereHas('customer', function ($customer) use ($search) {
                          $customer->where('name', 'LIKE', "%{$search}%")
                                   ->orWhere('contact', 'LIKE', "%{$search}%");
                      });
            });
        }
        $orders = $orders->latest()->paginate(10);
        return view('pantry.orders.index', compact('orders'));
    }

    public function OrderCreate()
    {
        $products  = PantryProduct::where('status', 1)->orderBy('product_name')->get();
        $customers = Customer::all();
        return view('pantry.orders.create', compact('products', 'customers'));
    }

    public function OrderStore(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id'  => 'required|array',
            'qty'         => 'required|array',
            'price'       => 'required|array',
            'grand_total' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            $order = PantryOrder::create([
                'order_no'     => 'ORD' . date('YmdHis'),
                'customer_id'  => $request->customer_id,
                'order_date'   => now(),
                'total_amount' => $request->grand_total,
                'order_status' => 'Preparing',
                'remarks'      => $request->remarks,
            ]);

            foreach ($request->product_id as $key => $productId) {
                PantryOrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $productId,
                    'qty'        => $request->qty[$key],
                    'price'      => $request->price[$key],
                    'subtotal'   => $request->qty[$key] * $request->price[$key],
                ]);
                PantryProduct::where('id', $productId)->decrement('stock_qty', $request->qty[$key]);
            }

            DB::commit();

            $order->load(['customer', 'items.product']);
            $productList = '';
            foreach ($order->items as $item) {
                $productList .= $item->product->product_name . ' x ' . $item->qty . ', ';
            }

            $productList = rtrim($productList, ', ');

            WhatsappService::sendFoodOrderMessage(
                $order->customer->contact,
                $order->customer->name,
                $order->order_no,
                date('d-m-Y', strtotime($order->order_date)),
                $productList,
                $order->total_amount,
                $order->order_status
            );

            return redirect()->route('order.index')->with('success', 'Order Created Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create pantry order', ['exception' => $e]);
            return back()->withInput()->with('error', 'Unable to create order. Please try again.');
        }
    }

    public function OrderShow($id)
    {
        $order = PantryOrder::with(['customer', 'items.product'])->findOrFail($id);
        return view('pantry.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:Pending,Preparing,Completed,Cancelled',
        ]);

        $order = PantryOrder::findOrFail($id);

        $order->update([
            'order_status' => $request->order_status,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Order status updated successfully.');
    }

    public function salesReport(Request $request)
    {
        $fromDate = $request->from_date;
        $toDate   = $request->to_date;

        $orders = PantryOrder::with('customer');
        if ($fromDate && $toDate) {
            $orders->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
        }

        $salesOrders = $orders->latest()->paginate(20);
        $totalSales  = PantryOrder::when(
            $fromDate && $toDate,
            function ($query) use ($fromDate, $toDate) {
                $query->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            }
        )->sum('total_amount');

        $totalOrders = PantryOrder::when(
            $fromDate && $toDate,
            function ($query) use ($fromDate, $toDate) {
                $query->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            }
        )->count();

        $completedOrders = PantryOrder::when(
            $fromDate && $toDate,
            function ($query) use ($fromDate, $toDate) {
                $query->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            }
        )->where('order_status', 'Completed')
            ->count();

        $pendingOrders = PantryOrder::when(
            $fromDate && $toDate,
            function ($query) use ($fromDate, $toDate) {
                $query->whereBetween(
                    'created_at',
                    [
                        $fromDate . ' 00:00:00',
                        $toDate . ' 23:59:59',
                    ]
                );
            }
        )->where('order_status', 'Pending')
            ->count();

        $productSales = PantryOrderItem::select('product_id',
            DB::raw('SUM(qty) as total_qty'),
            DB::raw('SUM(subtotal) as total_sales')
        )
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sales')
            ->get();

        return view('pantry.sales.index', compact(
            'salesOrders',
            'totalSales',
            'totalOrders',
            'completedOrders',
            'pendingOrders',
            'productSales'
        )
        );
    }
    
    public function OrderDestroy($id)
    {
        DB::beginTransaction();
        try {
            $order = PantryOrder::with('items')->findOrFail($id);
            foreach ($order->items as $item) {
                PantryProduct::where('id', $item->product_id)->increment('stock_qty', $item->qty);
            }

            PantryOrderItem::where('order_id', $order->id)->delete();
            $order->delete();

            DB::commit();
            return redirect()->route('order.index')->with('success', 'Order deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete pantry order', ['order_id' => $id, 'exception' => $e]);
            return redirect()->back()->with('error', 'Unable to delete order. Please try again.');
        }
    }
}
