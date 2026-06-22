@extends('layout.app')

@section('main')
    <div class="main-content">
        <section class="section">

            <div class="section-header">
                <h1>Dashboard</h1>
            </div>

            @if (auth()->user()->role == 'admin')
                <div class="section-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0">Dashboard Admin</h5>
                        <small class="text-muted">{{ now()->format('l, d F Y') }}</small>
                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <div class="card shadow border-0 h-100">
                                <div class="card-body">

                                    <h6 class="text-muted mb-3">Status Pesanan</h6>

                                    <div class="d-flex justify-content-between text-center">

                                        <div>
                                            <h5 class="text-warning mb-0">{{ $pending }}</h5>
                                            <small>Pending</small>
                                        </div>

                                        <div>
                                            <h5 class="text-primary mb-0">{{ $process }}</h5>
                                            <small>Process</small>
                                        </div>

                                        <div>
                                            <h5 class="text-success mb-0">{{ $done }}</h5>
                                            <small>Done</small>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card shadow border-0 h-100">
                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="text-muted mb-0">Pendapatan</h6>

                                        <div>
                                            <a href="?filter=today"
                                                class="btn btn-sm {{ $filter == 'today' ? 'btn-primary-kedai' : 'btn-outline-primary' }}">H</a>
                                            <a href="?filter=week"
                                                class="btn btn-sm {{ $filter == 'week' ? 'btn-primary-kedai' : 'btn-outline-primary' }}">M</a>
                                            <a href="?filter=month"
                                                class="btn btn-sm {{ $filter == 'month' ? 'btn-primary-kedai' : 'btn-outline-primary' }}">B</a>
                                            <a href="?filter=all"
                                                class="btn btn-sm {{ $filter == 'all' ? 'btn-primary-kedai' : 'btn-outline-primary' }}">A</a>
                                        </div>
                                    </div>

                                    <h3 class="text-success mb-0">
                                        Rp {{ number_format($total_revenue, 0, ',', '.') }}
                                    </h3>

                                    <small class="text-muted">
                                        @if ($filter == 'today')
                                            Hari Ini
                                        @elseif($filter == 'week')
                                            Minggu Ini
                                        @elseif($filter == 'month')
                                            Bulan Ini
                                        @else
                                            Semua Data
                                        @endif
                                    </small>

                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <div class="card shadow border-0 text-center h-100">
                                <div class="card-body">
                                    <h6 class="text-muted">Total Order Hari Ini</h6>
                                    <h2 class="text-primary">{{ $today_orders }}</h2>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card shadow border-0 h-100">
                                <div class="card-body">

                                    <h6 class="mb-3">Menu Terlaris</h6>

                                    @forelse ($best_selling_owner as $item)
                                        <div class="d-flex justify-content-between border-bottom py-2">
                                            <span>{{ $item->menu->name }}</span>
                                            <span class="badge badge-success">{{ $item->total_qty }} pcs</span>
                                        </div>
                                    @empty
                                        <p class="text-muted text-center">Belum ada data</p>
                                    @endforelse

                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card shadow border-0 mb-3">
                        <div class="card-body">

                            <h6 class="mb-3">Stok Hampir Habis</h6>

                            @forelse ($low_stock as $menu)
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span>{{ $menu->name }}</span>
                                    <span class="badge badge-danger">{{ $menu->stock }} tersisa</span>
                                </div>
                            @empty
                                <p class="text-muted text-center">Semua stok aman</p>
                            @endforelse

                        </div>
                    </div>

                    <div class="card shadow border-0">
                        <div class="card-body">

                            <h6 class="mb-3">Pesanan Terbaru</h6>

                            @forelse ($recent_orders as $order)
                                <div class="d-flex justify-content-between border-bottom py-2">

                                    <div>
                                        <strong>{{ $order->order_code }}</strong><br>
                                    </div>

                                    <span
                                        class="badge
                            @if ($order->status == 'pending_payment') badge-warning
                            @elseif($order->status == 'process') badge-primary
                            @elseif($order->status == 'expired') badge-danger
                            @else badge-success @endif">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>

                                </div>
                            @empty
                                <p class="text-muted text-center">Belum ada pesanan</p>
                            @endforelse

                        </div>
                    </div>

                </div>
            @elseif (auth()->user()->role == 'owner')
                <div class="section-body">

                    <div class="mb-4 text-center">
                        <a href="?filter=today"
                            class="btn {{ $filter == 'today' ? 'btn-primary-kedai' : 'btn-outline-primary' }}">
                            Hari Ini
                        </a>

                        <a href="?filter=week"
                            class="btn {{ $filter == 'week' ? 'btn-primary-kedai' : 'btn-outline-primary' }}">
                            Minggu Ini
                        </a>

                        <a href="?filter=month"
                            class="btn {{ $filter == 'month' ? 'btn-primary-kedai' : 'btn-outline-primary' }}">
                            Bulan Ini
                        </a>

                        <a href="?filter=all"
                            class="btn {{ $filter == 'all' ? 'btn-primary-kedai' : 'btn-outline-primary' }}">
                            All Time
                        </a>
                    </div>

                    <h6 class="text-muted text-center mb-4">
                        @if ($filter == 'today')
                            Hari Ini ({{ now()->format('d M Y') }})
                        @elseif ($filter == 'week')
                            Minggu Ini
                        @elseif ($filter == 'month')
                            Bulan {{ now()->format('F Y') }}
                        @else
                            Semua Data
                        @endif
                    </h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card shadow border-0 text-center">
                                <div class="card-body">
                                    <h6 class="text-muted">Total Pesanan</h6>
                                    <h2 class="text-primary">{{ $total_orders }}</h2>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card shadow border-0 text-center">
                                <div class="card-body">
                                    <h6 class="text-muted">Pendapatan</h6>
                                    <h2 class="text-success">
                                        Rp {{ number_format($total_revenue, 0, ',', '.') }}
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow border-0">
                        <div class="card-body">
                            <h5 class="mb-3">Menu Terlaris</h5>

                            @forelse ($best_selling_owner as $item)
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span>{{ $item->menu->name }}</span>
                                    <span class="badge badge-success">{{ $item->total_qty }} pcs</span>
                                </div>
                            @empty
                                <p class="text-muted text-center">Belum ada data</p>
                            @endforelse
                        </div>
                    </div>

                </div>
            @endif

        </section>
    </div>
@endsection
