@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title text-dark font-weight-bold">Inventori Spare Part</h2>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('spare-parts.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Tambah Spare Part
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
                    <th>Kode</th>
                    <th>Nama Item</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($spareParts as $sp)
                <tr>
                    <td><span class="text-muted font-weight-bold">{{ $sp->kode }}</span></td>
                    <td class="font-weight-medium text-dark">{{ $sp->nama }}</td>
                    <td>Rp {{ number_format($sp->harga, 0, ',', '.') }}</td>
                    <td>
                        <span class="font-weight-bold {{ $sp->isStokMenurun() ? 'text-danger' : 'text-dark' }}">
                            {{ $sp->stok }}
                        </span>
                        @if($sp->isStokMenurun())
                            <span class="badge bg-danger-lt ms-2">Menipis</span>
                        @endif
                    </td>
                    <td>{{ $sp->satuan }}</td>
                    <td>
                        <a href="{{ route('spare-parts.edit', $sp->id) }}" class="btn btn-sm btn-light text-primary me-1"><i class="ti ti-edit"></i></a>
                        <form action="{{ route('spare-parts.destroy', $sp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus item ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="ti ti-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada data inventori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection