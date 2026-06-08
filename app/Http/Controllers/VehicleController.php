<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('customer')->latest()->get();
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $customers = Customer::orderBy('nama')->get();
        return view('vehicles.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'no_polisi' => 'required|string|max:20',
            'merk' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'tahun' => 'required|string|max:4',
            'warna' => 'nullable|string|max:30',
        ]);

        Vehicle::create($validated);
        return redirect()->route('vehicles.index')->with('success', 'Data kendaraan berhasil ditambahkan!');
    }

    public function edit(Vehicle $vehicle)
    {
        $customers = Customer::orderBy('nama')->get();
        return view('vehicles.edit', compact('vehicle', 'customers'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'no_polisi' => 'required|string|max:20',
            'merk' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'tahun' => 'required|string|max:4',
            'warna' => 'nullable|string|max:30',
        ]);

        $vehicle->update($validated);
        return redirect()->route('vehicles.index')->with('success', 'Data kendaraan berhasil diperbarui!');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Data kendaraan berhasil dihapus!');
    }
}