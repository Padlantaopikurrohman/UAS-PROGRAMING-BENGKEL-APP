<?php

namespace App\Http\Controllers;

use App\Models\SparePart;
use Illuminate\Http\Request;

class SparePartController extends Controller
{
    public function index()
    {
        $spareParts = SparePart::oldest('kode')->get();
        return view('spare-parts.index', compact('spareParts'));
    }

    public function create()
    {
        return view('spare-parts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|unique:spare_parts,kode|max:20',
            'nama' => 'required|string|max:255',
            'satuan' => 'required|string|max:20',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        SparePart::create($validated);
        return redirect()->route('spare-parts.index')->with('success', 'Suku cadang berhasil ditambahkan!');
    }

    public function edit(SparePart $sparePart)
    {
        return view('spare-parts.edit', compact('sparePart'));
    }

    public function update(Request $request, SparePart $sparePart)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:spare_parts,kode,' . $sparePart->id,
            'nama' => 'required|string|max:255',
            'satuan' => 'required|string|max:20',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        $sparePart->update($validated);
        return redirect()->route('spare-parts.index')->with('success', 'Suku cadang berhasil diperbarui!');
    }

    public function destroy(SparePart $sparePart)
    {
        $sparePart->delete();
        return redirect()->route('spare-parts.index')->with('success', 'Suku cadang berhasil dihapus!');
    }
}