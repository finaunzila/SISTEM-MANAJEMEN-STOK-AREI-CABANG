<aside class="sidebar">
    <style>
        .sidebar {
            height: 100%;
            width: 260px;
            background: #fff;
            border-right: 1px solid #e5e5e5;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
            display: flex;
            flex-direction: column;
            margin: 24px;
            padding: 16px;
            font-family: Arial, sans-serif;
        }

        .sidebar-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #000;
            border-radius: 50%;
        }

        .sidebar-profile small { color: #777; font-size: 12px; }
        
        .sidebar-search input { 
            width: 100%; 
            padding: 8px 8px 8px 30px; 
            border-radius: 8px; 
            background: url('/images/search-icon.png') no-repeat 10px center; 
            background-size: 15px 15px; 
            border: 1px solid #000; 
            margin-bottom: 15px; 
        }

        .sidebar-menu, .sidebar-bottom { list-style: none; padding: 0; margin: 0; }
        
        .sidebar-menu li a, .sidebar-bottom li a, .sidebar-menu li button { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            padding: 10px; 
            text-decoration: none; 
            color: #000; 
            font-size: 14px; 
            border-radius: 8px; 
            width: 100%;
            border: none;
            background: none;
            text-align: left;
            cursor: pointer;
        }

        .sidebar-menu li a:hover, .sidebar-bottom li a:hover, .sidebar-menu li button:hover { 
            background: #f2f2f2; 
        }

        /* Styling untuk menu aktif (warna merah Arei) */
        .sidebar-menu li a.active { 
            color: #E6091A; 
            font-weight: bold; 
        }

        .sidebar-bottom { 
            margin-top: auto; 
            border-top: 1px solid #e5e5e5; 
            padding-top: 20px; 
        }

        .text-red { color: #E6091A; font-weight: bold; }
        .arrow { margin-left: auto; }
    </style>

    <div class="sidebar-profile">
        <div class="avatar"></div>
        <div style="display: flex; flex-direction: column;">
            <strong>{{ auth()->user()->name ?? 'Admin Arei' }}</strong>
            <small>{{ auth()->user()->email ?? 'admin@arei.com' }}</small>
        </div>
    </div>

    <div class="sidebar-search">
        <input type="text" placeholder="Cari">
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <img src="{{ asset('images/menu-dasbor.png') }}" width="16" height="16">
                Dasbor
            </a>
        </li>

        <li>
            <a href="{{ route('produk.index') }}" class="{{ request()->is('produk*') ? 'active' : '' }}">
                <img src="{{ asset('images/menu-manajemen-produk.png') }}" width="16" height="16">
                Manajemen Produk
            </a>
        </li>

        <li>
            <a href="{{ route('retur.index') }}" class="{{ request()->is('retur*') ? 'active' : '' }}">
                <img src="{{ asset('images/menu-retur.png') }}" width="16" height="16">
                Retur
            </a>
        </li>

        <li>
            <a href="{{ route('permintaan.index') }}" class="{{ request()->is('permintaan*') || request()->is('penerimaan*') ? 'active' : '' }}">
                <img src="{{ asset('images/menu-operasional.png') }}" width="16" height="16">
                <span class="{{ request()->is('permintaan*') || request()->is('penerimaan*') ? 'text-red' : '' }}">Operasional Gudang</span>
            </a>
        </li>

        <li>
            <a href="{{ route('setoran.index') }}" class="{{ request()->is('setoran*') ? 'active' : '' }}">
                <img src="{{ asset('images/menu-operasional.png') }}" width="16" height="16">
                Setoran Cabang
            </a>
        </li>
    </ul>

    <ul class="sidebar-bottom">
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <img src="{{ asset('images/menu-logout.png') }}" width="16" height="16" alt="Logout">
                    Keluar
                </button>
            </form>
        </li>
    </ul>
</aside>