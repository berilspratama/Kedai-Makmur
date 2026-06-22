@extends('layout.app')

@section('title', 'Manajemen Kategori')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')<div class="main-content">
        <section class="section">
            <div class="section-header d-flex justify-content-between">
                <h1>Pesanan</h1>
            </div>

            <div class="section-body">
                <div class="card">
                    <div class="card-header">
                        <h4 style="color: #801e1e">Daftar Pesanan</h4>
                    </div>

                    <div class="card-body">
                        <form method="GET" class="mb-3">
                            <div class="input-group">

                                <div class="col-md-5">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Cari kode" value="{{ request('search') }}">
                                </div>

                                <div class="col-md-3">
                                    <select name="status" class="form-control">
                                        <option value="">-- Belum Selesai --</option>
                                        <option value="pending_payment"
                                            {{ request('status') == 'pending_payment' ? 'selected' : '' }}>
                                            Pending
                                        </option>
                                        <option value="process" {{ request('status') == 'process' ? 'selected' : '' }}>
                                            Process
                                        </option>
                                        <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>
                                            Done
                                        </option>
                                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>
                                            Expired
                                        </option>
                                    </select>
                                </div>

                                <button class="btn btn-primary-kedai">
                                    Cari
                                </button>

                                @if (request('search'))
                                    <a href="{{ url()->current() }}" class="btn btn-secondary">
                                        Reset
                                    </a>
                                @endif

                            </div>
                        </form>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Pesanan</th>
                                        <th>Nama Customer</th>
                                        <th>Total Harga</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($orders as $order)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $order->order_code }}</td>
                                            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                            <td>
                                                @if ($order->status == 'pending_payment')
                                                    <span class="badge badge-warning">Pending Payment</span>
                                                @elseif ($order->status == 'process')
                                                    <span class="badge badge-info">Process</span>
                                                @elseif ($order->status == 'expired')
                                                    <span class="badge badge-danger">Expired</span>
                                                @elseif ($order->status == 'done')
                                                    <span class="badge badge-success">Done</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-primary-kedai" data-toggle="modal"
                                                    data-target="#editOrderModal{{ $order->id }}">
                                                    Detail
                                                </button>
                                                @if ($order->status == 'pending_payment')
                                                    <button type="button" class="btn btn-info" data-toggle="modal"
                                                        data-target="#prosesOrderModal{{ $order->id }}">
                                                        Proses
                                                    </button>
                                                @elseif ($order->status == 'process')
                                                    <form action="/order/done/{{ $order->id }}" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-success">Selesai</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                Tidak ada pesanan ditemukan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    @foreach ($orders as $order)
        <!-- Modal Detail Pesanan -->
        @include('Page.Employee.Order.modal.detail')
        <!-- Modal Proses Pesanan -->
        @include('Page.Employee.Order.modal.proses')
    @endforeach
@endsection

@push('scripts')
    <!-- JS Libraies -->

    <!-- Page Specific JS File -->
@endpush
