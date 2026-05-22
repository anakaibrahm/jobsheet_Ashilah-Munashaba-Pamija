@extends('layouts.admin.layout')

@section('content')

<div class="row mb-4">
    <div class="col-12">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">

            <div>
                <h1 class="h3">Kelola Handphone</h1>
                <p class="text-muted mb-0">Kelola data handphone NexaPhone.</p>
            </div>

            <a href="{{ route('admin.handphone.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Handphone
            </a>

        </div>

    </div>
</div>

<div class="row mb-4">
    <div class="col-12">

        <div class="card">
            <div class="card-body">

                <form method="GET"
                    action="{{ route('admin.handphone.index') }}"
                    class="d-flex gap-2">

                    <input type="text"
                        name="q"
                        value="{{ $q }}"
                        class="form-control"
                        placeholder="Cari handphone...">

                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-search"></i>
                    </button>

                    @if($q)
                        <a href="{{ route('admin.handphone.index') }}"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif

                </form>

            </div>
        </div>

    </div>
</div>

<div class="row">
    <div class="col-12">

        <div class="card">
            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">

                        {{ session('success') }}

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>

                    </div>
                @endif

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>OS</th>
                                <th>Tahun</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($phones as $phone)

                                <tr>

                                    <td>{{ $phone->nama }}</td>

                                    <td>
                                        Rp {{ number_format($phone->harga, 0, ',', '.') }}
                                    </td>

                                    <td>{{ $phone->stok }}</td>

                                    <td>{{ $phone->os }}</td>

                                    <td>{{ $phone->tahun }}</td>

                                    <td>

                                        <div class="btn-group" role="group">

                                            <a href="{{ route('admin.handphone.edit', $phone->id) }}"
                                                class="btn btn-sm btn-outline-primary">

                                                <i class="bi bi-pencil"></i>

                                            </a>

                                            <form method="POST"
                                                action="{{ route('admin.handphone.destroy', $phone->id) }}"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus handphone ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada data handphone.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                @if($phones->hasPages())

                    <div class="d-flex justify-content-center mt-4">
                        {{ $phones->appends(request()->query())->links() }}
                    </div>

                @endif

            </div>
        </div>

    </div>
</div>

@endsection