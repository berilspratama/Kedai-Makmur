<div class="modal fade" id="addMenuModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Tambah Menu</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="/menu" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                    <div class="form-group">
                        <label for="menuImage">Gambar Menu</label>
                        <input type="file" class="form-control" id="image" name="image" required>
                    </div>
                    <div class="form-group
">
                        <label for="menuName">Nama Menu</label>
                        <input type="text" class="form-control" id="menuName" name="name"
                            placeholder="Masukkan nama menu">
                    </div>
                    <div class="form-group">
                        <label for="menuCategory">Kategori</label>
                        <select class="form-control" id="menuCategory" name="category">
                            <option disabled selected hidden>Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="menuPrice">Harga</label>
                        <input type="number" class="form-control" id="menuPrice" name="price"
                            placeholder="Masukkan harga menu">
                    </div>
                    <div class="form-group">
                        <label for="menuStock">Deskripsi</label>
                        <input type="text" class="form-control" id="menuStock" name="description"
                            placeholder="Masukkan deskripsi menu">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-kedai">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
