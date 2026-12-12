<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etalase;
use App\Models\Item;
use App\Models\Order;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Dashboard ringkas untuk Admin ThriftVibe Store.
     */
    public function index(): View
    {
        $totalEtalase        = Etalase::count();
        $totalBarangTersedia = Item::where('stok', '>', 0)->count();
        $totalPesanan        = Order::count();
        $totalOmzet          = Order::sum('subtotal');

        $pesananTerbaru = Order::with(['user', 'item'])
            ->latest()
            ->take(5)
            ->get();

        $barangStokTipis = Item::with('etalase')
            ->where('stok', '<=', 2)
            ->orderBy('stok', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalEtalase',
            'totalBarangTersedia',
            'totalPesanan',
            'totalOmzet',
            'pesananTerbaru',
            'barangStokTipis'
        ));
    }

    /**
     * Halaman Daftar Penjualan (orders) untuk Admin.
     */
    public function sales(): View
    {
        $orders = Order::with(['user', 'item'])
            ->latest()
            ->paginate(15);

        $totalOmzet   = Order::sum('subtotal');
        $totalTerjual = Order::sum('qty');

        return view('admin.penjualan.index', compact('orders', 'totalOmzet', 'totalTerjual'));
    }
}
