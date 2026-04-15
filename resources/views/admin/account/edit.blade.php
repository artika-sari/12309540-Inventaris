@extends('template.sidebar')
@section('title', 'Edit Account')

@section('content')
<div class="card border-0 shadow-sm p-4">

    <div class="mb-4">
        <h2 class="h4 fw-bold text-dark mb-1">Edit Account</h2>
        <p class="text-muted small">
            Update data akun di bawah ini.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.account.update', $account->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Nama Lengkap</label>
                <input type="text"
                       name="nama"
                       value="{{ old('nama', $account->nama) }}"
                       class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                       placeholder="Masukkan nama lengkap">

                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email', $account->email) }}"
                       class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                       placeholder="Masukkan email">

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Role</label>
                <select name="role"
                        class="form-select {{ $errors->has('role') ? 'is-invalid' : '' }}">

                    <option value="1" {{ $account->role == 1 ? 'selected' : '' }}>
                        Admin
                    </option>
                    <option value="2" {{ $account->role == 2 ? 'selected' : '' }}>
                        Operator
                    </option>

                </select>

                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-4">
                <label class="form-label fw-bold">Password Baru (Opsional)</label>
                <input type="password"
                       name="new_password"
                       class="form-control {{ $errors->has('new_password') ? 'is-invalid' : '' }}"
                       placeholder="Kosongkan jika tidak ingin mengganti password">

                @error('new_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3">

            <a href="{{ route('admin.account.index', $account->role == 1 ? '1' : '2') }}"
               class="btn btn-light border px-4 fw-bold text-secondary">
                Kembali
            </a>

            <button type="submit" class="btn btn-dark px-4 fw-bold">
                Update Data
            </button>

        </div>
    </form>

</div>
@endsection
