@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <h2 class="page-title text-dark font-weight-bold">Tambah Kendaraan Baru</h2>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="{{ route('vehicles.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label required">Pemilik Pelanggan</label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">-- Pilih Pemilik --</option>
                            @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->nama }} ({{ $c->no_hp }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Nomor Polisi (Plat)</label>
                        <input type="text" name="no_polisi" class="form-control" placeholder="Contoh: B 1234 ABC" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Merk Kendaraan</label>
                            <input type="text" name="merk" class="form-control" placeholder="Contoh: Honda / Toyota" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Model / Seri</label>
                            <input type="text" name="model" class="form-control" placeholder="Contoh: Vario / Avanza" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Tahun Pembuatan</label>
                            <input type="number" name="tahun" class="form-control" placeholder="Contoh: 2022" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Warna Kendaraan</label>
                            <input type="text" name="warna" class="form-control" placeholder="Contoh: Hitam Metalik">
                        </div>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('vehicles.index') }}" class="btn btn-link link-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Kendaraan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection