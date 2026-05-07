<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Required to run raw DB queries

class DashboardController extends Controller
{
    public function index() 
    {
        // Query the v_Daily_Sales_Summary SQL View
        $salesSummary = DB::table('v_Daily_Sales_Summary')
                        ->orderBy('sale_date', 'desc')
                        ->limit(7) // Get last 7 days
                        ->get();

        // Query the v_Low_Stock_Alerts SQL View
        $lowStockAlerts = DB::table('v_Low_Stock_Alerts')
                        ->get();

        // Pass the data to the resources/views/dashboard.blade.php file
        return view('dashboard', compact('salesSummary', 'lowStockAlerts'));
    }
}