@extends('Page.Customer.layout')

@section('content')
    {{-- SEARCH --}}
    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari menu...">

            <button class="btn btn-primary">
                Cari
            </button>
        </div>
    </form>

    {{-- FILTER CATEGORY --}}
    <div class="mb-3 text-center">

        <a href="{{ url()->current() }}"
            class="btn btn-sm {{ request('category') ? 'btn-outline-secondary' : 'btn-primary' }}">
            Semua
        </a>

        @foreach ($categories as $category)
            <a href="?category={{ $category->id }}&search={{ request('search') }}"
                class="btn btn-sm
            {{ request('category') == $category->id ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ $category->name }}
            </a>
        @endforeach

    </div>

    <h4 class="mb-3">Daftar Menu</h4>

    <div class="row">
        @if ($menus->isEmpty())
            <div class="text-center text-muted mt-4">
                <h5>Menu tidak ditemukan 😢</h5>
            </div>
        @endif
        @foreach ($menus as $menu)
            <div class="col-md-4 col-6 mb-3">
                <div class="card h-100 shadow-sm border-0">

                    <img src="{{ asset('menuimg/' . $menu->image) }}" class="card-img-top"
                        style="height:180px; object-fit:cover;">

                    <div class="card-body d-flex flex-column">

                        <h6 class="font-weight-bold mb-1">
                            {{ $menu->name }}
                        </h6>

                        <small class="text-muted mb-2">
                            {{ $menu->category->name ?? '-' }}
                        </small>

                        <p class="text-success font-weight-bold">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </p>
                        @if ($menu->stock <= 0)
                            <button class="btn btn-danger" disabled>Menu Habis</button>
                        @else
                            <button class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#orderrModal{{ $menu->id }}">
                                Pesan
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @include('Page.Customer.modal.order')
        @endforeach
    </div>
@endsection
