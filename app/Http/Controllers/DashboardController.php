<?php
namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\Customer;
use App\Models\SparePart;
use App\Models\Mechanic;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'pendapatan_hari_ini' => WorkOrder::whereDate('updated_at', today())
                                        ->where('status', 'selesai')
                                        ->sum('total_biaya'),
            'wo_aktif'            => WorkOrder::whereIn('status', ['menunggu', 'proses'])->count(),
            'pelanggan_baru'      => Customer::whereMonth('created_at', now()->month)->count(),
            'stok_menipis'        => SparePart::whereColumn('stok', '<=', 'stok_minimum')->count(),
            'wo_terbaru'          => WorkOrder::with(['customer', 'vehicle', 'mechanic'])
                                        ->latest()->take(6)->get(),
            'mekanik_aktif'       => Mechanic::where('status', 'aktif')
                                        ->withCount(['workOrders as wo_aktif' => fn($q) =>
                                            $q->whereIn('status', ['menunggu', 'proses'])
                                        ])->get(),
        ];

        return view('dashboard', $data);
    }
}