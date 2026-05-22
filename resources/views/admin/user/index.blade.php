@extends('layouts.admin.layout')

@section('content')

<div class="row mb-4">
    <div class="col-12">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">

            <div>
                <h1 class="h3">Kelola User</h1>

                <p class="text-muted mb-0">
                    Kelola seluruh data pengguna sistem.
                </p>
            </div>

            <a href="{{ route('admin.user.create', ['type' => $type]) }}"
                class="btn btn-primary">

                <i class="bi bi-plus-circle me-1"></i>
                Tambah User

            </a>

        </div>

    </div>
</div>

<div class="row mb-4">
    <div class="col-12">

        <div class="card">
            <div class="card-body">

                <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">

                    <div class="btn-group" role="group">

                        @foreach($types as $key => $label)

                            <a href="{{ route('admin.user.index', ['type' => $key]) }}"
                                class="btn {{ $type === $key ? 'btn-primary' : 'btn-outline-secondary' }}">

                                {{ $label }}

                            </a>

                        @endforeach

                    </div>

                    <form method="GET"
                        action="{{ route('admin.user.index') }}"
                        class="d-flex gap-2">

                        <input type="hidden" name="type" value="{{ $type }}">

                        <input type="text"
                            name="q"
                            value="{{ $q }}"
                            class="form-control"
                            placeholder="Cari user...">

                        <button type="submit" class="btn btn-outline-secondary">
                            <i class="bi bi-search"></i>
                        </button>

                        @if($q)

                            <a href="{{ route('admin.user.index', ['type' => $type]) }}"
                                class="btn btn-outline-secondary">

                                <i class="bi bi-x-circle"></i>

                            </a>

                        @endif

                    </form>

                </div>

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
                                <th>Email</th>
                                <th>No HP</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($users as $user)

                                <tr>

                                    <td>{{ $user->nama }}</td>

                                    <td>{{ $user->email }}</td>

                                    <td>{{ $user->no_hp }}</td>

                                    <td>

                                        <div class="btn-group" role="group">

                                            <a href="{{ route('admin.user.edit', [
                                                'id' => $user->id,
                                                'type' => $type
                                            ]) }}"
                                                class="btn btn-sm btn-outline-primary">

                                                <i class="bi bi-pencil"></i>

                                            </a>

                                            <form method="POST"
                                                action="{{ route('admin.user.destroy', $user->id) }}"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus user ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <input type="hidden" name="type" value="{{ $type }}">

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

                                    <td colspan="4"
                                        class="text-center text-muted">

                                        Belum ada data user.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                @if($users->hasPages())

                    <div class="d-flex justify-content-center mt-4">

                        {{ $users->appends(request()->query())->links() }}

                    </div>

                @endif

            </div>
        </div>

    </div>
</div>

@endsection