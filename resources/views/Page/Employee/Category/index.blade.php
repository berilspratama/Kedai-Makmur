@extends('layout.app')

@section('title', 'Manajemen Kategori')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')<div class="main-content">
        <section class="section">
            <div class="section-header d-flex justify-content-between">
                <h1>Kategori</h1>
                <button type="button" class="btn btn-primary-kedai" data-toggle="modal" data-target="#addCategoryModal">
                    Tambah Kategori
                </button>
            </div>

            <div class="section-body">
                <div class="card">
                    <div class="card-header">
                        <h4 style="color: #801e1e">Daftar Kategori</h4>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Kategori</th>
                                        <th>Jumlah Menu</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $category)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $category->name }}</td>
                                            <td>{{ $category->menus_count }}</td>
                                            <td class="d-flex">
                                                <form>
                                                    <button type="button" class="btn btn-warning" data-toggle="modal"
                                                        data-target="#editCategoryModal{{ $category->id }}">
                                                        Edit
                                                    </button>
                                                </form>

                                                <form class="mx-2" action="/category/{{ $category->id }}" method="POST">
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
    @foreach ($categories as $category)
        @include('Page.Employee.Category.Modal.edit')
    @endforeach
    @include('Page.Employee.Category.Modal.add')
@endsection

@push('scripts')
    <!-- JS Libraies -->

    <!-- Page Specific JS File -->
@endpush
