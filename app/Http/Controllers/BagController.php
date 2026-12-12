<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BagController extends Controller
{
    /**
     * Menampilkan Shopping Bag dari Laravel Session.
     */
    public function index(): View
    {
        $sessionBag = session()->get('bag', []);
        $bagItems   = [];
        $grandTotal = 0;

        if (! empty($sessionBag)) {
            $items = Item::with('etalase')
                ->whereIn('id', array_keys($sessionBag))
                ->get()
                ->keyBy('id');

            foreach ($sessionBag as $itemId => $entry) {
                if (isset($items[$itemId])) {
                    $item     = $items[$itemId];
                    $qty      = (int) ($entry['qty'] ?? 1);
                    $subtotal = $item->harga * $qty;
                    $grandTotal += $subtotal;

                    $bagItems[] = [
                        'item'     => $item,
                        'qty'      => $qty,
                        'subtotal' => $subtotal,
                    ];
                }
            }
        }

        return view('buyer.bag', compact('bagItems', 'grandTotal'));
    }

    /**
     * Menambahkan barang ke Session Shopping Bag.
     */
    public function add(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'qty' => ['nullable', 'integer', 'min:1'],
        ]);

        $qtyTambah = (int) ($validated['qty'] ?? 1);

        if ($item->stok <= 0) {
            return back()->with('error', 'Maaf, "' . $item->nama_barang . '" sudah Sold Out.');
        }

        $bag = session()->get('bag', []);
        $qtySekarang = isset($bag[$item->id]) ? (int) $bag[$item->id]['qty'] : 0;
        $qtyBaru = $qtySekarang + $qtyTambah;

        if ($qtyBaru > $item->stok) {
            return back()->with(
                'error',
                'Jumlah melebihi stok tersedia. Stok "' . $item->nama_barang . '" tersisa ' . $item->stok . ' pcs.'
            );
        }

        $bag[$item->id] = [
            'item_id'     => $item->id,
            'nama_barang' => $item->nama_barang,
            'merek'       => $item->merek,
            'ukuran'      => $item->ukuran,
            'harga'       => $item->harga,
            'gambar'      => $item->gambar,
            'qty'         => $qtyBaru,
        ];

        session()->put('bag', $bag);

        return redirect()->route('bag.index')
            ->with('success', '"' . $item->nama_barang . '" ditambahkan ke Shopping Bag.');
    }

    /**
     * Mengubah qty barang pada Session Shopping Bag.
     */
    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $qtyBaru = (int) $validated['qty'];

        if ($item->stok <= 0) {
            return back()->with('error', '"' . $item->nama_barang . '" sudah Sold Out.');
        }

        if ($qtyBaru > $item->stok) {
            return back()->with(
                'error',
                'Stok "' . $item->nama_barang . '" hanya tersisa ' . $item->stok . ' pcs.'
            );
        }

        $bag = session()->get('bag', []);

        if (isset($bag[$item->id])) {
            $bag[$item->id]['qty'] = $qtyBaru;
            session()->put('bag', $bag);
        }

        return redirect()->route('bag.index')
            ->with('success', 'Qty "' . $item->nama_barang . '" berhasil diperbarui.');
    }

    /**
     * Menghapus satu barang dari Session Shopping Bag.
     */
    public function remove(Item $item): RedirectResponse
    {
        $bag = session()->get('bag', []);

        if (isset($bag[$item->id])) {
            unset($bag[$item->id]);
            session()->put('bag', $bag);
        }

        return redirect()->route('bag.index')
            ->with('success', 'Barang dihapus dari Shopping Bag.');
    }

    /**
     * Proses Checkout: validasi stok, simpan ke orders, decrement stok items, kosongkan Session.
     */
    public function checkout(): RedirectResponse
    {
        $bag = session()->get('bag', []);

        if (empty($bag)) {
            return redirect()->route('bag.index')
                ->with('error', 'Shopping Bag Anda masih kosong.');
        }

        try {
            DB::transaction(function () use ($bag) {
                $siapCheckout = [];

                foreach ($bag as $itemId => $entry) {
                    $qty  = (int) ($entry['qty'] ?? 0);
                    $item = Item::where('id', $itemId)->lockForUpdate()->first();

                    if (! $item) {
                        throw new \RuntimeException('Salah satu barang di Shopping Bag sudah tidak tersedia.');
                    }

                    if ($qty <= 0) {
                        throw new \RuntimeException('Qty pembelian untuk "' . $item->nama_barang . '" tidak valid.');
                    }

                    if ($item->stok <= 0) {
                        throw new \RuntimeException('Checkout ditolak! "' . $item->nama_barang . '" sudah Sold Out.');
                    }

                    if ($item->stok < $qty) {
                        throw new \RuntimeException(
                            'Checkout ditolak! Stok "' . $item->nama_barang . '" tidak mencukupi (tersisa ' . $item->stok . ' pcs).'
                        );
                    }

                    $siapCheckout[] = [
                        'item' => $item,
                        'qty'  => $qty,
                    ];
                }

                foreach ($siapCheckout as $row) {
                    /** @var \App\Models\Item $item */
                    $item = $row['item'];
                    $qty  = $row['qty'];

                    Order::create([
                        'user_id'      => Auth::id(),
                        'item_id'      => $item->id,
                        'qty'          => $qty,
                        'subtotal'     => $item->harga * $qty,
                        'status_order' => 'Lunas',
                    ]);

                    $item->decrement('stok', $qty);
                }
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('bag.index')->with('error', $e->getMessage());
        }

        session()->forget('bag');

        return redirect()->route('buyer.orders')
            ->with('success', 'Checkout berhasil! Pesanan tercatat dengan status Lunas dan stok otomatis berkurang.');
    }
}
