@extends('layout.app')

@section('main')
    <div class="main-content">
        <section class="section">

            <div class="section-header">
                <h1>Laporan Pendapatan</h1>
            </div>

            <div class="section-body">

                <form method="GET" class="mb-4">
                    <div class="row g-2">

                        <div class="col-md-3">
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>

                        <div class="col-md-3">
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>

                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Cari kode"
                                value="{{ request('search') }}">
                        </div>

                        <div class="col-md-2 d-flex gap-2">
                            <button class="btn btn-primary w-100">
                                Cari
                            </button>
                            <a href="{{ url()->current() }}" class="btn btn-secondary w-100">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>

                <div class="row">

                    <div class="col-md-3 mb-3">
                        <div class="card shadow border-0 text-center h-100">
                            <div class="card-body">
                                <h6 class="text-muted">Total</h6>
                                <h4 class="text-success">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card shadow border-0 text-center h-100">
                            <div class="card-body">
                                <h6 class="text-muted">Hari Ini</h6>
                                <h5>Rp {{ number_format($today, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card shadow border-0 text-center h-100">
                            <div class="card-body">
                                <h6 class="text-muted">Minggu Ini</h6>
                                <h5>Rp {{ number_format($week, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card shadow border-0 text-center h-100">
                            <div class="card-body">
                                <h6 class="text-muted">Bulan Ini</h6>
                                <h5>Rp {{ number_format($month, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card shadow border-0">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Detail Transaksi</h5>

                            <small class="text-muted">
                                Total Data: {{ $orders->count() }}
                            </small>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">

                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nomor Meja</th>
                                        <th>Total</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($orders as $order)
                                        <tr>
                                            <td>
                                                <strong>{{ $order->order_code }}</strong>
                                            </td>

                                            <td>
                                                {{ $order->table_number !== null ? $order->table_number : "Take Away"; }}
                                            </td>

                                            <td class="text-success fw-bold">
                                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                            </td>

                                            <td>
                                                {{ $order->created_at->format('d M Y') }}<br>
                                                <small class="text-muted">
                                                    {{ $order->created_at->format('H:i') }}
                                                </small>
                                            </td>

                                            <td>
                                                <button type="button" class="btn btn-primary-kedai" data-toggle="modal"
                                                    data-target="#editOrderModal{{ $order->id }}">
                                                    Detail
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">
                                                Tidak ada data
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
        @include('Page.Employee.report.modal.detail')
    @endforeach
@endsection
