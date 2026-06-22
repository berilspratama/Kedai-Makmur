@extends('Page.Customer.layout')

@section('content')
<div class="container mt-4">

    <h4 class="mb-3">🛒 Keranjang</h4>

    @if(session('cart') && count($cart) > 0)

        @php $grandTotal = 0; @endphp

        <div class="card shadow-sm">
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-hover mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>Menu</th>
                                <th>Harga</th>
                                <th style="width:140px;">Qty</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($cart as $id => $item)
                                @php
                                    $total = $item['price'] * $item['qty'];
                                    $grandTotal += $total;
                                @endphp

                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('menuimg/'.$item['img']) }}"
                                                width="60" class="rounded me-2">
                                            <div>
                                                <div class="fw-bold">{{ $item['name'] }}</div>
                                                @if(!empty($item['notes']))
                                                    <small class="text-muted">
                                                        📝 {{ $item['notes'] }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-success">
                                        Rp {{ number_format($item['price'],0,',','.') }}
                                    </td>

                                    <td>
                                        <form action="/cart/update/{{ $id }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            <input type="number" name="qty"
                                                value="{{ $item['qty'] }}" min="1"
                                                class="form-control form-control-sm">
                                            <button class="btn btn-sm btn-primary">
                                                ✔
                                            </button>
                                        </form>
                                    </td>

                                    <td class="fw-bold">
                                        Rp {{ number_format($total,0,',','.') }}
                                    </td>

                                    <td>
                                        <form action="/cart/remove/{{ $id }}" method="POST">
                                            @csrf
                                            <button class="btn btn-danger btn-sm">
                                                🗑
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        {{-- TOTAL + CHECKOUT --}}
        <div class="card shadow-sm mt-3">
            <div class="card-body d-flex justify-content-between align-items-center">

                <h5 class="mb-0">
                    Total:
                    <span class="text-success">
                        Rp {{ number_format($grandTotal,0,',','.') }}
                    </span>
                </h5>

                <a href="/checkout" class="btn btn-success">
                    Checkout →
                </a>

            </div>
        </div>

    @else

        <div class="card shadow-sm text-center p-4">
            <div class="text-muted">
                <h5>🛒 Keranjang Kosong</h5>
                <p>Silakan pilih menu terlebih dahulu</p>
                <a href="{{ url()->previous() }}" class="btn btn-primary btn-sm">
                    Kembali ke Menu
                </a>
            </div>
        </div>

    @endif

</div>
@endsection
