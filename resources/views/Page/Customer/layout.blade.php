<!DOCTYPE html>
<html>

<head>
    <title>Menu - Kedai Makmur</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/swal-helper.js') }}"></script>
</head>

<body style="background:#f5f5f5">

    <nav class="navbar navbar-dark bg-dark px-3">
        <div>
            <img src="../assets/img/logokedaii.png" alt="logo" width="50">
            <a href="/menu-customer" class="navbar-brand mb-0 h5">Kedai Makmur</a>
        </div>
        <a href="/cart" class="btn btn-warning btn-sm">
            Keranjang
        </a>
    </nav>

    <div class="container mt-3">
        @yield('content')
    </div>
    <script>
        @if (session('success'))
            alertSuccess('Berhasil', "{{ session('success') }}")
        @endif

        @if (session('error'))
            alertError('Gagal', "{{ session('error') }}")
        @endif

        @if (session('warning'))
            alertWarning('Perhatian', "{{ session('warning') }}")
        @endif
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
