@extends('template.sidebar')
@section('title', 'Create Account')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <div class="mb-4">
        <h2 class="h4 fw-bold text-dark mb-1">Tambah Akun Baru</h2>
        <p class="text-muted small">
            Silahkan isi data akun dengan lengkap. <br>
            <span class="text-danger fw-bold">p.s password otomatis: 4 karakter awal email + nomor urut.</span>
        </p>
    </div>

    <form action="{{ route('admin.account.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Nama Lengkap</label>
                <input type="text" name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap (ex: Admin Wikrama)"
                    class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}">

                @error('nama')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email (ex: admin@gmail.com)"
                    class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}">

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-12 mb-4">
                <label class="form-label fw-bold">Role Akun</label>
                <select name="role"
                    class="form-select {{ $errors->has('role') ? 'is-invalid' : '' }}">
                    <option value="" selected disabled>Pilih Role</option>
                    <option value="1" {{ old('role') == '1' ? 'selected' : '' }}>Admin</option>
                    <option value="2" {{ old('role') == '2' ? 'selected' : '' }}>Operator</option>
                </select>

                @error('role')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <button type="submit" class="btn btn-dark px-4 fw-bold">
                Simpan Data
            </button>
            <a href="{{ route('admin.account.index', 'admin') }}" class="btn btn-light border px-4 fw-bold text-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
