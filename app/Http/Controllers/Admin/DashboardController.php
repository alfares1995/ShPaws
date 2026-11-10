<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\ContactTicket;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with live metrics.
     */
    public function index()
    {
        // Revenue calculations
        $totalRevenue = Order::whereNotIn('status', ['cancelled', 'refunded'])->sum('total_amount');
        
        // Orders metrics
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();

        // Products metrics
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $lowStockProducts = Product::where('track_stock', true)
            ->whereColumn('stock_quantity', '<=', 'min_stock_level')
            ->count();

        // Customer metrics
        $totalCustomers = User::where('role', 'user')->count();

        // Inquiries metrics
        $openTickets = ContactTicket::where('status', 'open')->count();
        $totalTickets = ContactTicket::count();

        // Recent Orders (latest 6)
        $recentOrders = Order::with('user:id,name,email')
            ->latest()
            ->take(6)
            ->get();

        // Recent Inquiries (latest 4)
        $recentTickets = ContactTicket::latest()
            ->take(4)
            ->get();

        // Low stock items list (for alert box)
        $lowStockList = Product::where('track_stock', true)
            ->whereColumn('stock_quantity', '<=', 'min_stock_level')
            ->take(4)
            ->get(['id', 'name', 'sku', 'stock_quantity', 'min_stock_level', 'price']);

        return Inertia::render('admin/dashboard', [
            'stats' => [
                'revenue' => round($totalRevenue, 2),
                'totalOrders' => $totalOrders,
                'pendingOrders' => $pendingOrders,
                'processingOrders' => $processingOrders,
                'shippedOrders' => $shippedOrders,
                'deliveredOrders' => $deliveredOrders,
                'totalProducts' => $totalProducts,
                'activeProducts' => $activeProducts,
                'lowStockProducts' => $lowStockProducts,
                'totalCustomers' => $totalCustomers,
                'openTickets' => $openTickets,
                'totalTickets' => $totalTickets,
            ],
            'recentOrders' => $recentOrders,
            'recentTickets' => $recentTickets,
            'lowStockList' => $lowStockList,
        ]);
    }
}
