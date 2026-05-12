<?php

namespace App\Http\Controllers;

use App\Models\DeliveryDetail;
use App\Models\DeliveryHeader;
use App\Models\Product;
use App\Models\Staff;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    public function create()
    {
        $products  = Product::orderBy('product_name')->get();
        $suppliers = Supplier::orderBy('last_name')->get();

        return view('delivery.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_first_name'       => 'required|string|max:100',
            'supplier_middle_name'      => 'nullable|string|max:100',
            'supplier_last_name'        => 'required|string|max:100',
            'supplier_phone'            => 'nullable|string|max:50',
            'supplier_email'            => 'nullable|email|max:255',
            'supplier_address'          => 'nullable|string|max:500',
            'supplier_city'             => 'nullable|string|max:100',
            'invoice_num'               => 'required|string|max:255',
            'delivery_date'             => 'required|date',
            'items'                     => 'required|array|min:1',
            'items.*.product_id'        => 'required|exists:products,product_id',
            'items.*.quantity_received' => 'required|integer|min:1',
            'items.*.unit_cost'         => 'required|numeric|min:0',
            'items.*.expiration_date'   => 'nullable|date',
        ]);

        $staff = $this->resolveStaff();

        DB::transaction(function () use ($request, $staff) {

            $supplier = Supplier::firstOrCreate(
                [
                    'first_name' => $request->supplier_first_name,
                    'last_name'  => $request->supplier_last_name,
                ],
                [
                    'middle_name'  => $request->supplier_middle_name,
                    'phone_number' => $request->supplier_phone,
                    'email'        => $request->supplier_email,
                    'address'      => $request->supplier_address,
                    'city'         => $request->supplier_city,
                ]
            );

            $header = DeliveryHeader::create([
                'supplier_id'  => $supplier->supplier_id,
                'staff_id'     => $staff->staff_id,
                'invoice_num'  => $request->invoice_num,
                'delivery_date' => $request->delivery_date,
            ]);

    
            foreach ($request->items as $item) {
                DeliveryDetail::create([
                    'delivery_id'       => $header->delivery_id,
                    'product_id'        => $item['product_id'],
                    'quantity_received' => $item['quantity_received'],
                    'remaining_stock'   => $item['quantity_received'],
                    'unit_cost'         => $item['unit_cost'],
                    'expiration_date'   => $item['expiration_date'] ?? null,
                ]);
            }
        });

        return redirect()->route('dashboard')
                         ->with('success', 'Delivery recorded successfully.');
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
