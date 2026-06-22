<div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Kategori</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form action="/category/update" method="POST">
                @csrf
                @method('PATCH')
                <input type="text" name="id" value="{{ $category->id }}" hidden>

                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text" name="name" class="form-control" value="{{ $category->name }}"
                            required>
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
