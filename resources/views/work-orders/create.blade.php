@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <h2 class="page-title text-dark font-weight-bold">Buat Work Order Baru</h2>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="{{ route('work-orders.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Pilih Pelanggan</label>
                            <select name="customer_id" class="form-select" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Pilih Kendaraan</label>
                            <select name="vehicle_id" class="form-select" required>
                                <option value="">-- Pilih Kendaraan (No. Polisi) --</option>
                                @foreach($vehicles as $v)
                                <option value="{{ $v->id }}">{{ $v->no_polisi }} — {{ $v->model }} ({{ $v->customer->nama }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Mekanik Penanggung Jawab</label>
                            <select name="mechanic_id" class="form-select" required>
                                <option value="">-- Pilih Mekanik --</option>
                                @foreach($mechanics as $m)
                                <option value="{{ $m->id }}">{{ $m->nama }} ({{ $m->spesialisasi ?? 'Umum' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Tanggal Masuk Servis</label>
                            <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-day') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keluhan Utama Kendaraan</label>
                        <textarea name="keluhan" rows="3" class="form-control" placeholder="Contoh: Ganti oli rutin, rem belakang blong, mesin brebet..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label required">Estimasi Total Biaya Awal (Rp)</label>
                        <input type="number" name="total_biaya" class="form-control" placeholder="0" required>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('work-orders.index') }}" class="btn btn-link link-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Buat Antrean Work Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection