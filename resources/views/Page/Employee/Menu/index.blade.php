@extends('layout.app')

@section('title', 'Manajemen Menu')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header d-flex justify-content-between">
                <h1>Menu</h1>
                <button type="button" class="btn btn-primary-kedai" data-toggle="modal" data-target="#addMenuModal">
                    Tambah Menu
                </button>
            </div>

            <div class="section-body">
                <div class="card">
                    <div class="card-header">
                        <h4 style="color: #801e1e">Daftar Menu</h4>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Foto Menu</th>
                                        <th>Nama Menu</th>
                                        <th>Kategori</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- data menu akan ditampilkan di sini --}}
                                    {{-- contoh tampilan statis (sementara) --}}
                                    @foreach ($menus as $menu)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><button type="button" class="btn btn-primary-kedai" data-toggle="modal"
                                                    data-target="#viewimg{{ $menu->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                            <td>{{ $menu->name }}</td>
                                            <td>{{ $menu->category->name }}</td>
                                            <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                            <td>{{ $menu->stock }}</td>
                                            <td>
                                                <button type="button" class="btn btn-warning" data-toggle="modal"
                                                    data-target="#editMenuModal{{ $menu->id }}">
                                                    Edit
                                                </button>
                                                <button type="button" class="btn btn-primary-kedai" data-toggle="modal"
                                                    data-target="#editStockMenuModal{{ $menu->id }}">
                                                    Tambah Stok
                                                </button>
                                                <form action="/menu/{{ $menu->id }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    @foreach ($menus as $menu)
        <div class="modal fade" id="viewimg{{ $menu->id }}" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle">{{ $menu->name }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="{{ asset('menuimg/' . $menu->image) }}" alt="{{ $menu->name }}" class="img-fluid">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        @include('Page.Employee.Menu.Modal.edit')
        @include('Page.Employee.Menu.Modal.stock')
    @endforeach
    @include('Page.Employee.Menu.Modal.add')
@endsection

@push('scripts')
    <!-- JS Libraies -->

    <!-- Page Specific JS File -->
@endpush
