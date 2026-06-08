@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <h2 class="page-title text-dark font-weight-bold">Update Progres Work Order — {{ $workOrder->no_wo }}</h2>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="mb-3 border-bottom pb-3">
                    <div class="text-muted small">Pelanggan / Kendaraan</div>
                    <div class="font-weight-bold text-dark fs-3">{{ $workOrder->customer->nama }} — {{ $workOrder->vehicle->no_polisi }} ({{ $workOrder->vehicle->model }})</div>
                    <div class="text-muted mt-2 small">Keluhan:</div>
                    <div class="text-dark italic">"{{ $workOrder->keluhan ?? '-' }}"</div>
                </div>

                <form action="{{ route('work-orders.update', $workOrder->id) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label required">Ubah Mekanik Penanggung Jawab</label>
                        <select name="mechanic_id" class="form-select" required>
                            @foreach($mechanics as $m)
                            <option value="{{ $m->id }}" {{ $workOrder->mechanic_id == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Status Pengerjaan</label>
                        <select name="status" class="form-select" required>
                            <option value="menunggu" {{ $workOrder->status == 'menunggu' ? 'selected' : '' }}>Menunggu (Antrean)</option>
                            <option value="proses" {{ $workOrder->status == 'proses' ? 'selected' : '' }}>Dalam Proses Servis</option>
                            <option value="selesai" {{ $workOrder->status == 'selesai' ? 'selected' : '' }}>Selesai / Bisa Diambil</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Total Biaya Akhir (Rp)</label>
                        <input type="number" name="total_biaya" class="form-control" value="{{ $workOrder->total_biaya }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Servis / Suku Cadang yang Diganti</label>
                        <textarea name="catatan" rows="3" class="form-control" placeholder="Tulis sparepart yang diganti atau catatan tambahan mekanik...">{{ $workOrder->catatan }}</textarea>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('work-orders.index') }}" class="btn btn-link link-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Update Work Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection