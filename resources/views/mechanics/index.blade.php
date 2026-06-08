@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title text-dark font-weight-bold">Daftar Mekanik</h2>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('mechanics.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Tambah Mekanik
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
                    <th>Nama Mekanik</th>
                    <th>No. HP</th>
                    <th>Spesialisasi</th>
                    <th>Status</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mechanics as $m)
                <tr>
                    <td class="font-weight-medium text-dark">{{ $m->nama }}</td>
                    <td>{{ $m->no_hp }}</td>
                    <td>{{ $m->spesialisasi ?? 'Umum' }}</td>
                    <td>
                        <span class="badge {{ $m->status == 'aktif' ? 'bg-success-lt' : 'bg-secondary-lt' }}">
                            {{ ucfirst($m->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('mechanics.edit', $m->id) }}" class="btn btn-sm btn-light text-primary me-1"><i class="ti ti-edit"></i></a>
                        <form action="{{ route('mechanics.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mekanik ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="ti ti-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data mekanik.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection