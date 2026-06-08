@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <h2 class="page-title text-dark font-weight-bold">Edit Suku Cadang</h2>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="{{ route('spare-parts.update', $sparePart->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label required">Kode Part</label>
                        <input type="text" name="kode" class="form-control" value="{{ $sparePart->kode }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Nama Suku Cadang</label>
                        <input type="text" name="nama" class="form-control" value="{{ $sparePart->nama }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Harga Jual (Rp)</label>
                            <input type="number" name="harga" class="form-control" value="{{ $sparePart->harga }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Satuan</label>
                            <input type="text" name="satuan" class="form-control" value="{{ $sparePart->satuan }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Stok</label>
                            <input type="number" name="stok" class="form-control" value="{{ $sparePart->stok }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Stok Minimum Peringatan</label>
                            <input type="number" name="stok_minimum" class="form-control" value="{{ $sparePart->stok_minimum }}" required>
                        </div>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('spare-parts.index') }}" class="btn btn-link link-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Perbarui Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection