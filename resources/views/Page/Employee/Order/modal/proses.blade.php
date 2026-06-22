<div class="modal fade" id="prosesOrderModal{{ $order->id }}" tabindex="-1" role="dialog"
    aria-labelledby="prosesOrderModalLabel{{ $order->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="prosesOrderModalLabel{{ $order->id }}">Proses Pesanan -
                    {{ $order->order_code }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h6>Jenis Pesanan: {{ ucfirst(str_replace('_', ' ', $order->order_type)) }}</h6>
                <h6>Total Harga: Rp {{ number_format($order->total_price, 0, ',', '.') }}</h6>
                <hr>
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
                <div class="alert alert-success mt-3">
                    Pastikan pesanan sudah benar sebelum diproses & pastikan sudah membayar!!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <form action="/order/proses/{{ $order->id }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">Proses</button>
                </form>
            </div>
        </div>
    </div>
</div>
