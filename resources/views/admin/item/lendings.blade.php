@extends('template.sidebar')
@section('title', 'Lending Table')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 fw-bold text-dark mb-1">Lending Table</h2>
            <p class="text-muted small">Data of <span class="text-danger">.lendings</span></p>
        </div>
        <a href="{{ route('admin.item.index') }}" class="btn btn-secondary px-4">Back</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr class="text-muted small text-uppercase">
                    <th>#</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Name</th>
                    <th>Ket.</th>
                    <th>Date</th>
                    <th>Returned</th>
                    <th>Edited By</th>
                </tr>
            </thead>
            <tbody class="align-middle">
                @forelse($item->lendings as $index => $lending)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $item->nama }}</td>
                        <td>{{ $lending->total }}</td>
                        <td>{{ $lending->name }}</td>
                        <td>{{ $lending->notes ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($lending->date)->format('d F, Y') }}</td>
                        <td>
                            @if($lending->returned_at)
                                <span class="badge bg-success">returned</span>
                            @else
                                <span class="text-warning border border-warning px-2 py-1 small rounded">not returned</span>
                            @endif
                        </td>

                        <td class="fw-bold text-dark">
                            {{ $lending->user->username ?? 'operator wikrama' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted fst-italic">
                            Belum ada riwayat peminjaman untuk item ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
