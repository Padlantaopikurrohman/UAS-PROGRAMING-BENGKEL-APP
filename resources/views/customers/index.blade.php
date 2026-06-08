@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title text-dark font-weight-bold">Data Pelanggan</h2>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('customers.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Tambah Pelanggan
            </a>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success shadow-sm border-0 mb-3">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                <tr>
                    <td class="font-weight-medium text-dark">{{ $c->nama }}</td>
                    <td>{{ $c->no_hp }}</td>
                    <td>{{ $c->email ?? '-' }}</td>
                    <td>{{ Str::limit($c->alamat, 40) }}</td>
                    <td>
                        <a href="{{ route('customers.edit', $c->id) }}" class="btn btn-sm btn-light text-primary me-1"><i class="ti ti-edit"></i></a>
                        <form action="{{ route('customers.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="ti ti-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data pelanggan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection