@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <h2 class="page-title text-dark font-weight-bold">Tambah Pelanggan Baru</h2>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="{{ route('customers.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">No. WhatsApp / HP</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email (Opsional)</label>
                        <input type="email" name="email" class="form-control" placeholder="budi@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Rumah</label>
                        <textarea name="alamat" rows="3" class="form-control" placeholder="Alamat lengkap..."></textarea>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('customers.index') }}" class="btn btn-link link-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Pelanggan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection