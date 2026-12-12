<?php

namespace App\Http\Controllers;

use App\Models\Etalase;
use App\Models\Item;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ShopController extends Controller
{
    /**
     * Halaman Katalog Thrift dengan Search (GET nama_barang/merek) & Filter 4 Etalase.
     */
    public function index(Request $request): View
    {
        $search    = $request->query('search');
        $etalaseId = $request->query('etalase_id');

        $items = Item::with('etalase')
            ->when($search, function ($query, $search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama_barang', 'like', '%' . $search . '%')
                        ->orWhere('merek', 'like', '%' . $search . '%');
                });
            })
            ->when($etalaseId, function ($query, $etalaseId) {
                $query->where('etalase_id', $etalaseId);
            })
            ->latest()
            ->get();

        $etalases = Etalase::withCount('items')->orderBy('id')->get();

        return view('buyer.katalog', compact('items', 'etalases', 'search', 'etalaseId'));
    }

    /**
     * Halaman Detail Barang Thrift.
     */
    public function show(Item $item): View
    {
        $item->load('etalase');

        $rekomendasi = Item::with('etalase')
            ->where('etalase_id', $item->etalase_id)
            ->where('id', '!=', $item->id)
            ->take(3)
            ->get();

        return view('buyer.detail', compact('item', 'rekomendasi'));
    }

    /**
     * Halaman Riwayat Pesanan Buyer yang sedang login.
     */
    public function orders(): View
    {
        $orders = Order::with('item.etalase')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('buyer.orders', compact('orders'));
    }
}
