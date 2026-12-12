<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etalase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EtalaseController extends Controller
{
    public function index(): View
    {
        $etalases = Etalase::withCount('items')->latest()->get();

        return view('admin.etalase.index', compact('etalases'));
    }

    public function create(): View
    {
        return view('admin.etalase.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_etalase' => ['required', 'string', 'max:100', 'unique:etalases,nama_etalase'],
            'keterangan'   => ['nullable', 'string', 'max:500'],
        ], [
            'nama_etalase.required' => 'Nama etalase wajib diisi.',
            'nama_etalase.unique'   => 'Nama etalase sudah terdaftar.',
        ]);

        Etalase::create($validated);

        return redirect()->route('admin.etalase.index')
            ->with('success', 'Etalase baru berhasil ditambahkan.');
    }

    public function edit(Etalase $etalase): View
    {
        return view('admin.etalase.edit', compact('etalase'));
    }

    public function update(Request $request, Etalase $etalase): RedirectResponse
    {
        $validated = $request->validate([
            'nama_etalase' => ['required', 'string', 'max:100', 'unique:etalases,nama_etalase,' . $etalase->id],
            'keterangan'   => ['nullable', 'string', 'max:500'],
        ], [
            'nama_etalase.required' => 'Nama etalase wajib diisi.',
            'nama_etalase.unique'   => 'Nama etalase sudah digunakan.',
        ]);

        $etalase->update($validated);

        return redirect()->route('admin.etalase.index')
            ->with('success', 'Etalase berhasil diperbarui.');
    }

    public function destroy(Etalase $etalase): RedirectResponse
    {
        $etalase->delete();

        return redirect()->route('admin.etalase.index')
            ->with('success', 'Etalase berhasil dihapus.');
    }
}
