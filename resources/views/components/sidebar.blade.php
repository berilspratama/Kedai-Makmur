<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <img src="../assets/img/logokedaii.png" alt="logo" width="70">
            <a href="/">Kedai Makmur</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <img src="../assets/img/logokedaii.png" alt="logo" width="50">
        </div>
        <ul class="sidebar-menu">
            <li class="{{ $type_menu == 'dashboard' ? 'active' : '' }}">
                <a class="nav-link" href="/"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a>
            </li>
            @if (auth()->user()->role == 'admin')
                <li class="{{ $type_menu == 'category' ? 'active' : '' }}">
                    <a class="nav-link" href="/category"><i class="fa-solid fa-list"></i> <span>Kategori</span></a>
                </li>
                <li class="{{ $type_menu == 'menu' ? 'active' : '' }}">
                    <a class="nav-link" href="/menu"><i class="fa-solid fa-bowl-food"></i> <span>Menu</span></a>
                </li>
                <li class="{{ $type_menu == 'order' ? 'active' : '' }}">
                    <a class="nav-link" href="/order"><i class="fa-solid fa-shopping-cart"></i>
                        <span>Pesanan</span></a>
                </li>
                <li class="{{ $type_menu == 'report' ? 'active' : '' }}">
                    <a class="nav-link" href="/report"><i class="fa-solid fa-money-bill"></i> <span>Laporan
                            Pendapatan</span></a>
                </li>
            @endif
        </ul>

        <div class="hide-sidebar-mini mt-4 mb-4 p-3">

        </div>
    </aside>
</div>
