@extends('layouts.admin.layout')

@section('content')

<div class="row mb-4">
    <div class="col-12">

        <div class="d-flex align-items-center gap-3">

            <a href="{{ route('admin.handphone.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
            </a>

            <div>
                <h1 class="h3 mb-0">Edit Handphone</h1>
                <p class="text-muted mb-0">Edit data handphone.</p>
            </div>

        </div>

    </div>
</div>

<div class="row">
    <div class="col-lg-8">

        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{ route('admin.handphone.update', $phone->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="nama" class="form-label">
                                Nama Handphone <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control @error('nama') is-invalid @enderror"
                                id="nama"
                                name="nama"
                                value="{{ old('nama', $phone->nama) }}"
                                required>

                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="harga" class="form-label">
                                Harga <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                class="form-control @error('harga') is-invalid @enderror"
                                id="harga"
                                name="harga"
                                value="{{ old('harga', $phone->harga) }}"
                                min="0"
                                required>

                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="cpu" class="form-label">
                                CPU <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control @error('cpu') is-invalid @enderror"
                                id="cpu"
                                name="cpu"
                                value="{{ old('cpu', $phone->cpu) }}"
                                required>

                            @error('cpu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="ram" class="form-label">
                                RAM <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control @error('ram') is-invalid @enderror"
                                id="ram"
                                name="ram"
                                value="{{ old('ram', $phone->ram) }}"
                                required>

                            @error('ram')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="rom" class="form-label">
                                ROM <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control @error('rom') is-invalid @enderror"
                                id="rom"
                                name="rom"
                                value="{{ old('rom', $phone->rom) }}"
                                required>

                            @error('rom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="baterai" class="form-label">
                                Baterai <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control @error('baterai') is-invalid @enderror"
                                id="baterai"
                                name="baterai"
                                value="{{ old('baterai', $phone->baterai) }}"
                                required>

                            @error('baterai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="stok" class="form-label">
                                Stok <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                class="form-control @error('stok') is-invalid @enderror"
                                id="stok"
                                name="stok"
                                value="{{ old('stok', $phone->stok) }}"
                                min="0"
                                required>

                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="os" class="form-label">
                                OS <span class="text-danger">*</span>
                            </label>

                            <select class="form-select @error('os') is-invalid @enderror"
                                id="os"
                                name="os"
                                required>

                                <option value="">Pilih OS</option>

                                <option value="Android"
                                    {{ old('os', $phone->os) == 'Android' ? 'selected' : '' }}>
                                    Android
                                </option>

                                <option value="iOS"
                                    {{ old('os', $phone->os) == 'iOS' ? 'selected' : '' }}>
                                    iOS
                                </option>

                            </select>

                            @error('os')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="tahun" class="form-label">
                                Tahun <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                class="form-control @error('tahun') is-invalid @enderror"
                                id="tahun"
                                name="tahun"
                                value="{{ old('tahun', $phone->tahun) }}"
                                min="2000"
                                max="2030"
                                required>

                            @error('tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label">
                                Deskripsi <span class="text-danger">*</span>
                            </label>

                            <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                id="deskripsi"
                                name="deskripsi"
                                rows="4"
                                required>{{ old('deskripsi', $phone->deskripsi) }}</textarea>

                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="d-flex gap-2 mt-4">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>
                            Update
                        </button>

                        <a href="{{ route('admin.handphone.index') }}"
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