<div class="modal fade" id="editStockMenuModal{{ $menu->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Menu {{ $menu->name }}</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form action="/menu/update/stock" method="POST">
                @csrf
                @method('PATCH')
                <input type="text" name="id" value="{{ $menu->id }}" hidden>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="menuName">Nama Menu</label>
                        <input type="text" class="form-control" id="menuName" name="name"
                            value="{{ $menu->name }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="menuStock">Stock</label>
                        <input type="number" class="form-control" id="menuStock" name="stock"
                            value="{{ $menu->stock }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary-kedai">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
