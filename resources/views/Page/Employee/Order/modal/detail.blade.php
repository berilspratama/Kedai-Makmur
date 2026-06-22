<div class="modal fade" id="editOrderModal{{ $order->id }}" tabindex="-1" role="dialog"
    aria-labelledby="editOrderModalLabel{{ $order->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editOrderModalLabel{{ $order->id }}">Detail Pesanan -
                    {{ $order->order_code }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h6>Jenis Pesanan: {{ ucfirst(str_replace('_', ' ', $order->order_type)) }}</h6>
                @if ($order->order_type == 'dinein')
                    <h6>No Meja: {{ $order->table_number }}</h6>
                @endif
                <h6>Total Harga: Rp {{ number_format($order->total_price, 0, ',', '.') }}</h6>
                <hr>
                @if ($order->status == '')

                @else

                @endif
                <h5>Detail Menu:</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->details as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $detail->menu->name }}</td>
                                <td>{{ $detail->qty }}</td>
                                <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->qty * $detail->price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
