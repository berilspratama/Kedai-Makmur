<div class="modal fade" id="orderrModal{{ $menu->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/cart/add/{{ $menu->id }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">{{ $menu->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <p class="text-success">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </p>

                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="qty" value="1" min="1"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan (optional)</label>
                        <textarea name="notes" class="form-control"
                            placeholder="Contoh: tidak pedas"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary w-100">
                        Tambah ke Keranjang
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
