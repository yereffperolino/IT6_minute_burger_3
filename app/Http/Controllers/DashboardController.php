<?php

namespace App\Http\Controllers;

use App\Models\DeliveryDetail;
use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // SUMMARY STATS
        $totalProducts = Product::count();

        $lowStockCount = Product::whereRaw('total_quantity <= min_stock_level')->count();

        $wastageToday = StockOut::whereDate('date_removed', now()->toDateString())
                                ->sum('quantity_removed');

        // TOTAL INVENTORY
        $totalValue = DeliveryDetail::where('remaining_stock', '>', 0)
                                    ->selectRaw('SUM(remaining_stock * unit_cost) as val')
                                    ->value('val') ?? 0;

        // PRODUCT LIST SA MAIN TABLE
        $products = Product::orderBy('product_name')->get();

        // CALL PARA SA 3 VIEW
        $expirationAlerts = DB::table('view_expiration_alert')
                               ->orderBy('Expiration_Date')
                               ->get();

        $wastageHistory = DB::table('view_wastage_tracking')
                             ->whereDate('Date_removed', now()->toDateString())
                             ->orderByDesc('Date_removed')
                             ->get();

        $inventoryHistory = DB::table('view_inventory_history')
                               ->orderByDesc('Delivery_Date')
                               ->limit(10)
                               ->get();

                               
        return view('dashboard', compact(
            'totalProducts',
            'lowStockCount',
            'wastageToday',
            'totalValue',
            'products',
            'expirationAlerts',
            'wastageHistory',
            'inventoryHistory'
        ));
    }
}
