@extends('template.sidebar')
@section('title', 'Account')

@section('content')
<div class="card border-0 shadow-sm p-4">

    @if(session('generated_password'))
        <div class="alert alert-success">
            <strong>Akun berhasil dibuat!</strong><br>
            Password: <b>{{ session('generated_password') }}</b>
        </div>
    @endif

    @if(session('reset_success'))
        <div class="alert alert-warning">
            {{ session('reset_success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="h4 fw-bold text-dark mb-1">
                {{ ucfirst($type) }} Accounts Table
            </h4>
            <p class="text-muted small fst-italic">
                Add, delete, update {{ $type }} accounts <br>
                <span class="text-danger fst-italic">
                    p.s password = 4 huruf email + nomor
                </span>
            </p>
        </div>

        @if (Auth::user()->role == 1)
        <div class="d-flex gap-2">
            <a href="{{ route('admin.account.export') }}" class="btn btn-outline-secondary px-3 fw-semibold small">
                Export Excel
            </a>
            <a href="{{ route('admin.account.create') }}" class="btn btn-dark px-4 fw-bold">
                + Add Account
            </a>
        </div>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="bg-light">
                <tr class="small text-uppercase fw-bold">
                    <th class="text-center">#</th>
                    <th class="text-center">Nama</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>

            <tbody class="align-middle">
            @forelse($accounts as $index => $user)
                <tr>
                    <td class="text-center text-muted">
                        {{ $index + 1 }}
                    </td>

                    <td class="fw-bold">
                        {{ $user->nama}}
                    </td>

                    <td>
                        {{ $user->email }}
                    </td>

                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">

                            @if($type == '1')
                                <a href="{{ route('admin.account.edit', $user->id) }}"
                                   class="btn btn-outline-dark btn-sm">
                                    Edit
                                </a>
                            @endif

                            @if($type == '2')
                                <form action="{{ route('admin.account.reset', $user->id) }}"
                                      method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-outline-warning btn-sm"
                                            onclick="return confirm('Reset password user ini?')">
                                        Reset
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('admin.account.delete', $user->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus akun ini?')">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="4"
                        class="text-center py-4 text-muted fst-italic">
                        No {{ $type }} accounts found.
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection
