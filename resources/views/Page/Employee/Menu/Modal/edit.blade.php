<div class="modal fade" id="editMenuModal{{ $menu->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Menu {{ $menu->name }}</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form action="/menu/update" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <input type="text" name="id" value="{{ $menu->id }}" hidden>

                <div class="modal-body">
                    <div class="form-group">
                        <label for="menuImage">Gambar Menu</label>
                        <input type="file" class="form-control" id="image" name="image">
                    </div>
                    <div class="form-group">
                        <label for="menuName">Nama Menu</label>
                        <input type="text" class="form-control" id="menuName" name="name"
                            value="{{ $menu->name }}" required>
                    </div>
                    <div class="form-group">
                        <label for="menuCategory">Kategori</label>
                        <select class="form-control" id="menuCategory" name="category">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $menu->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="menuPrice">Harga</label>
                        <input type="number" class="form-control" id="menuPrice" name="price"
                            value="{{ $menu->price }}" required>
                    </div>
                    <div class="form-group">
                        <label for="menuStock">Deskripsi</label>
                        <input type="text" class="form-control" id="menuStock" name="description"
                            value="{{ $menu->description }}" required>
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
