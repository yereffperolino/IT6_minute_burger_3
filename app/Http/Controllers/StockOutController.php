<?php

namespace App\Http\Controllers;

use App\Models\DeliveryDetail;
use App\Models\Product;
use App\Models\Staff;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    public function create()
    {
        // SHOW ONLY SA MGA NAAY SULOD NA PRODUCT
        $products = Product::where('total_quantity', '>', 0)
                           ->orderBy('product_name')
                           ->get();

        return view('stockout.create', compact('products'));
    }

    public function batches(Product $product)
    {
        $batches = $product->activeBatches()
                           ->with('deliveryHeader:delivery_id,invoice_num,delivery_date')
                           ->get()
                           ->map(fn ($b) => [
                               'id'              => $b->delivery_detail_id,
                               'expiration_date' => $b->expiration_date?->format('Y-m-d'),
                               'remaining_stock' => $b->remaining_stock,
                               'unit_cost'       => $b->unit_cost,
                               'invoice'         => $b->deliveryHeader->invoice_num ?? '—',
                               'delivery_date'   => $b->deliveryHeader->delivery_date?->format('M d, Y') ?? '—',
                               'is_expired'      => $b->is_expired,
                           ]);

        return response()->json($batches);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'         => 'required|exists:products,product_id',
            'delivery_detail_id' => 'required|exists:delivery_details,delivery_detail_id',
            'quantity_removed'   => 'required|integer|min:1',
            'reason'             => 'required|in:expired,damaged,spoiled',
        ]);

        // PER BATCH
        $batch = DeliveryDetail::where('delivery_detail_id', $request->delivery_detail_id)
                               ->where('product_id', $request->product_id)
                               ->where('remaining_stock', '>', 0)
                               ->firstOrFail();

       
        if ($request->quantity_removed > $batch->remaining_stock) {
            return back()->withErrors([
                'quantity_removed' => "Only {$batch->remaining_stock} unit(s) remaining in this batch.",
            ])->withInput();
        }

        $staff = $this->resolveStaff();

        DB::transaction(function () use ($request, $batch, $staff) {

            // TRIGGER 1 and 2 1 is for before stock out and 2 for after stock out
            StockOut::create([
                'product_id'         => $request->product_id,
                'staff_id'           => $staff->staff_id,
                'delivery_detail_id' => $batch->delivery_detail_id,
                'quantity_removed'   => $request->quantity_removed,
                'reason'             => $request->reason,
                'date_removed'       => now()->toDateString(),
            ]);
            
        });

        return redirect()->route('dashboard')
                         ->with('success', 'Stock out recorded successfully.');
    }

   

    private function resolveStaff(): Staff
    {
        $user  = auth()->user();
        $staff = Staff::where('user_id', $user->id)->first();

        if (!$staff) {
            $parts = explode(' ', $user->name, 3);
            $staff = Staff::create([
                'user_id'     => $user->id,
                'first_name'  => $parts[0] ?? 'Staff',
                'middle_name' => count($parts) === 3 ? $parts[1] : null,
                'last_name'   => $parts[count($parts) - 1] ?? '',
                'role'        => 'staff',
                'email'       => $user->email,
            ]);
        }

        return $staff;
    }
}
