@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title text-dark font-weight-bold">Data Kendaraan</h2>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Tambah Kendaraan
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
                    <th>No. Polisi</th>
                    <th>Pemilik</th>
                    <th>Merk / Model</th>
                    <th>Tahun</th>
                    <th>Warna</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $v)
                <tr>
                    <td><span class="badge bg-dark-lt font-weight-bold fs-3">{{ $v->no_polisi }}</span></td>
                    <td class="font-weight-medium text-dark">{{ $v->customer->nama }}</td>
                    <td>{{ $v->merk }} — {{ $v->model }}</td>
                    <td>{{ $v->tahun }}</td>
                    <td>{{ $v->warna ?? '-' }}</td>
                    <td>
                        <a href="{{ route('vehicles.edit', $v->id) }}" class="btn btn-sm btn-light text-primary me-1"><i class="ti ti-edit"></i></a>
                        <form action="{{ route('vehicles.destroy', $v->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="ti ti-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada data kendaraan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection