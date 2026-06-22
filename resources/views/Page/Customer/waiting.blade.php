@extends('Page.Customer.layout')

@section('content')
    <div class="container mt-4">

        <div class="card shadow-sm">
            <div class="card-body text-center">

                <h4>🎟 Nomor Pesanan</h4>
                <h2 class="text-primary">{{ $order->order_code }}</h2>

                <p class="text-muted">
                    Silakan segera ke kasir untuk melakukan pembayaran
                </p>

            </div>
        </div>

        {{-- STATUS --}}
        <div class="card shadow-sm mt-3">
            <div class="card-body text-center">

                @php
                    $statusText = [
                        'pending_payment' => 'Menunggu Pembayaran',
                        'process' => 'Sedang Dimasak',
                        'done' => 'Selesai',
                        'expired' => 'Pesanan dibatalkan karena belum dibayar'
                    ];
                @endphp

                <h5>Status</h5>

                <span
                    class="badge
                @if ($order->status == 'pending_payment') bg-warning
                @elseif($order->status == 'process') bg-primary
                @elseif ($order->status == 'expired') bg-danger
                @else bg-success @endif
                p-2">

                    {{ $statusText[$order->status] }}
                </span>

            </div>
        </div>

        {{-- DETAIL PESANAN --}}
        <div class="card shadow-sm mt-3">
            <div class="card-body">

                <h5>Detail Pesanan</h5>

                @foreach ($order->details as $item)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $item->menu->name }} x{{ $item->qty }}</span>
                        <span>Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</span>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between mt-3">
                    <strong>Total</strong>
                    <strong class="text-success">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </strong>
                </div>

            </div>
        </div>

        @if ($order->status == 'done' || 'expired')
            <a href="/menu-customer" class="btn btn-warning mt-3">Kembali Ke Menu</a>
        @endif

    </div>
@endsection
