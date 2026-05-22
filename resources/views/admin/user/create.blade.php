@extends('layouts.admin.layout')

@section('content')

<div class="row mb-4">
    <div class="col-12">

        <div class="d-flex align-items-center gap-3">

            <a href="{{ route('admin.user.index', ['type' => $type]) }}"
                class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left"></i>

            </a>

            <div>
                <h1 class="h3 mb-0">Tambah {{ $types[$type] }}</h1>

                <p class="text-muted mb-0">
                    Tambahkan data {{ strtolower($types[$type]) }} baru.
                </p>
            </div>

        </div>

        <div class="mt-3">

            <div class="btn-group" role="group" aria-label="Pilih tipe user">

                @foreach($types as $key => $label)

                    <a href="{{ route('admin.user.create', ['type' => $key]) }}"
                        class="btn btn-sm {{ $type === $key ? 'btn-primary' : 'btn-outline-secondary' }}">

                        {{ $label }}

                    </a>

                @endforeach

            </div>

        </div>

    </div>
</div>

<div class="row">
    <div class="col-lg-8">

        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{ route('admin.user.store') }}">
                    @csrf

                    <input type="hidden" name="type" value="{{ $type }}">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label for="nama" class="form-label">
                                Nama <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control @error('nama') is-invalid @enderror"
                                id="nama"
                                name="nama"
                                value="{{ old('nama') }}"
                                required>

                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label for="email" class="form-label">
                                Email <span class="text-danger">*</span>
                            </label>

                            <input type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required>

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label for="password" class="form-label">
                                Password <span class="text-danger">*</span>
                            </label>

                            <input type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                required>

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label for="no_hp" class="form-label">
                                No. HP
                            </label>

                            <input type="text"
                                class="form-control @error('no_hp') is-invalid @enderror"
                                id="no_hp"
                                name="no_hp"
                                value="{{ old('no_hp') }}">

                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        @if($type === 'customer')

                            <div class="col-md-6">

                                <label for="jenis_kelamin" class="form-label">
                                    Jenis Kelamin
                                </label>

                                <select class="form-select @error('jenis_kelamin') is-invalid @enderror"
                                    id="jenis_kelamin"
                                    name="jenis_kelamin">

                                    <option value="">Pilih Jenis Kelamin</option>

                                    <option value="Laki-laki"
                                        {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>

                                        Laki-laki

                                    </option>

                                    <option value="Perempuan"
                                        {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>

                                        Perempuan

                                    </option>

                                </select>

                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                        @elseif($type === 'driver')

                            <div class="col-md-6">

                                <label for="plat_kendaraan" class="form-label">
                                    Plat Kendaraan
                                </label>

                                <input type="text"
                                    class="form-control @error('plat_kendaraan') is-invalid @enderror"
                                    id="plat_kendaraan"
                                    name="plat_kendaraan"
                                    value="{{ old('plat_kendaraan') }}">

                                @error('plat_kendaraan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="col-md-6">

                                <label for="jenis_kendaraan" class="form-label">
                                    Jenis Kendaraan
                                </label>

                                <input type="text"
                                    class="form-control @error('jenis_kendaraan') is-invalid @enderror"
                                    id="jenis_kendaraan"
                                    name="jenis_kendaraan"
                                    value="{{ old('jenis_kendaraan') }}">

                                @error('jenis_kendaraan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                        @else

                            <div class="col-md-6">

                                <label for="shift_kerja" class="form-label">
                                    Shift Kerja
                                </label>

                                <input type="text"
                                    class="form-control @error('shift_kerja') is-invalid @enderror"
                                    id="shift_kerja"
                                    name="shift_kerja"
                                    value="{{ old('shift_kerja') }}">

                                @error('shift_kerja')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                        @endif

                    </div>

                    <div class="d-flex gap-2 mt-4">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>
                            Simpan
                        </button>

                        <a href="{{ route('admin.user.index') }}"
                            class="btn btn-outline-secondary">

                            Batal

                        </a>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection