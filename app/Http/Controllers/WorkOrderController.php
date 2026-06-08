<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Mechanic;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    public function index()
    {
        $workOrders = WorkOrder::with(['customer', 'vehicle', 'mechanic'])->latest()->get();
        return view('work-orders.index', compact('workOrders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('nama')->get();
        $vehicles = Vehicle::orderBy('no_polisi')->get();
        $mechanics = Mechanic::where('status', 'aktif')->orderBy('nama')->get();
        return view('work-orders.create', compact('customers', 'vehicles', 'mechanics'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'mechanic_id' => 'required|exists:mechanics,id',
            'tanggal_masuk' => 'required|date',
            'total_biaya' => 'required|numeric|min:0',
            'keluhan' => 'nullable|string',
        ]);

        // Auto-generate No. Work Order (Contoh: WO-0001)
        $lastNo = WorkOrder::latest('id')->value('no_wo');
        $no_wo = $lastNo ? 'WO-' . str_pad((int)substr($lastNo, 3) + 1, 4, '0', STR_PAD_LEFT) : 'WO-0001';

        WorkOrder::create([
            'no_wo' => $no_wo,
            'customer_id' => $request->customer_id,
            'vehicle_id' => $request->vehicle_id,
            'mechanic_id' => $request->mechanic_id,
            'tanggal_masuk' => $request->tanggal_masuk,
            'status' => 'menunggu',
            'total_biaya' => $request->total_biaya,
            'keluhan' => $request->keluhan,
        ]);

        return redirect()->route('work-orders.index')->with('success', 'Work Order baru berhasil dibuat!');
    }

    public function edit(WorkOrder $workOrder)
    {
        $mechanics = Mechanic::where('status', 'aktif')->orderBy('nama')->get();
        return view('work-orders.edit', compact('workOrder', 'mechanics'));
    }

    public function update(Request $request, WorkOrder $workOrder)
    {
        $request->validate([
            'mechanic_id' => 'required|exists:mechanics,id',
            'status' => 'required|in:menunggu,proses,selesai',
            'total_biaya' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        $data = [
            'mechanic_id' => $request->mechanic_id,
            'status' => $request->status,
            'total_biaya' => $request->total_biaya,
            'catatan' => $request->catatan,
        ];

        // Jika status dirubah ke selesai, otomatis set tanggal_keluar hari ini
        if ($request->status == 'selesai' && !$workOrder->tanggal_keluar) {
            $data['tanggal_keluar'] = now()->toDateString();
        }

        $workOrder->update($data);
        return redirect()->route('work-orders.index')->with('success', 'Status Work Order berhasil diperbarui!');
    }

    public function destroy(WorkOrder $workOrder)
    {
        $workOrder->delete();
        return redirect()->route('work-orders.index')->with('success', 'Work Order berhasil dihapus!');
    }
}