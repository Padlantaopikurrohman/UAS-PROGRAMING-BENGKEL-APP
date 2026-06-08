<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use Illuminate\Http\Request;

class MechanicController extends Controller
{
    public function index()
    {
        $mechanics = Mechanic::latest()->get();
        return view('mechanics.index', compact('mechanics'));
    }

    public function create()
    {
        return view('mechanics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'spesialisasi' => 'nullable|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Mechanic::create($validated);
        return redirect()->route('mechanics.index')->with('success', 'Data mekanik berhasil ditambahkan!');
    }

    public function edit(Mechanic $mechanic)
    {
        return view('mechanics.edit', compact('mechanic'));
    }

    public function update(Request $request, Mechanic $mechanic)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'spesialisasi' => 'nullable|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $mechanic->update($validated);
        return redirect()->route('mechanics.index')->with('success', 'Data mekanik berhasil diperbarui!');
    }

    public function destroy(Mechanic $mechanic)
    {
        $mechanic->delete();
        return redirect()->route('mechanics.index')->with('success', 'Data mekanik berhasil dihapus!');
    }
}