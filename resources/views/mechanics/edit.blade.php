@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <h2 class="page-title text-dark font-weight-bold">Edit Data Mekanik</h2>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="{{ route('mechanics.update', $mechanic->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ $mechanic->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ $mechanic->no_hp }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Spesialisasi</label>
                        <input type="text" name="spesialisasi" class="form-control" value="{{ $mechanic->spesialisasi }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif" {{ $mechanic->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ $mechanic->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('mechanics.index') }}" class="btn btn-link link-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection