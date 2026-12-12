<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etalase;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemController extends Controller
{
    /**
     * Daftar barang thrift dengan Search (GET nama_barang/merek) & Filter Etalase.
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
            ->paginate(10)
            ->withQueryString();

        $etalases = Etalase::orderBy('nama_etalase')->get();

        return view('admin.item.index', compact('items', 'etalases', 'search', 'etalaseId'));
    }

    public function create(): View
    {
        $etalases = Etalase::orderBy('nama_etalase')->get();

        return view('admin.item.create', compact('etalases'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'etalase_id'  => ['required', 'exists:etalases,id'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'merek'       => ['required', 'string', 'max:100'],
            'ukuran'      => ['required', 'string', 'max:50'],
            'kondisi'     => ['required', 'string', 'max:80'],
            'harga'       => ['required', 'integer', 'min:0'],
            'stok'        => ['required', 'integer', 'min:0'],
            'deskripsi'   => ['nullable', 'string'],
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('thrift', 'public');
        }

        Item::create($validated);

        return redirect()->route('admin.item.index')
            ->with('success', 'Barang thrift berhasil ditambahkan.');
    }

    public function edit(Item $item): View
    {
        $etalases = Etalase::orderBy('nama_etalase')->get();

        return view('admin.item.edit', compact('item', 'etalases'));
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'etalase_id'  => ['required', 'exists:etalases,id'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'merek'       => ['required', 'string', 'max:100'],
            'ukuran'      => ['required', 'string', 'max:50'],
            'kondisi'     => ['required', 'string', 'max:80'],
            'harga'       => ['required', 'integer', 'min:0'],
            'stok'        => ['required', 'integer', 'min:0'],
            'deskripsi'   => ['nullable', 'string'],
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
                Storage::disk('public')->delete($item->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('thrift', 'public');
        }

        $item->update($validated);

        return redirect()->route('admin.item.index')
            ->with('success', 'Data barang thrift berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }

        $item->delete();

        return redirect()->route('admin.item.index')
            ->with('success', 'Barang thrift berhasil dihapus.');
    }
}
