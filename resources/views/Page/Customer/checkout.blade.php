@extends('Page.Customer.layout')

@section('content')
    <div class="container mt-4">

        <div class="card shadow-sm">
            <div class="card-body">

                <h4 class="mb-3">🧾 Checkout</h4>

                <form action="/checkout/process" method="POST">
                    @csrf

                    {{-- TIPE ORDER --}}
                    <div class="mb-3">
                        <label class="form-label">Tipe Pesanan</label>
                        <select name="order_type" class="form-select" id="order_type" required>
                            <option value="">-- Pilih --</option>
                            <option value="dinein">Dine In</option>
                            <option value="takeaway">Take Away</option>
                        </select>
                    </div>

                    {{-- NOMOR MEJA --}}
                    <div class="mb-3" id="table_input" style="display:none;">
                        <label class="form-label">Nomor Meja</label>
                        <input type="number" name="table_number" class="form-control" placeholder="Contoh: 3">
                    </div>

                    {{-- BUTTON --}}
                    <div class="d-grid mt-3">
                        <button class="btn btn-success">
                            Buat Pesanan →
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    {{-- SCRIPT --}}
    <script>
        const orderType = document.getElementById('order_type');
        const tableInput = document.getElementById('table_input');

        orderType.addEventListener('change', function() {
            if (this.value === 'dinein') {
                tableInput.style.display = 'block';
            } else {
                tableInput.style.display = 'none';
            }
        });
    </script>
@endsection
