<aside class="left-sidebar" data-sidebarbg="skin6">
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar" data-sidebarbg="skin6">
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                {{-- DASHBOARD --}}
                <li class="sidebar-item">
                    <a class="sidebar-link sidebar-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('author.dashboard') ? 'active' : '' }}"
                       href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('author.dashboard') }}"
                       aria-expanded="false">
                       <i data-feather="home" class="feather-icon"></i>
                       <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                {{-- USER (Hanya Admin) --}}
                @if(Auth::user()->role === 'admin')
                    <li class="sidebar-item">
                        <a class="sidebar-link sidebar-link {{ request()->routeIs('admin.user') ? 'active' : '' }}"
                           href="{{ route('admin.user') }}"
                           aria-expanded="false">
                           <i data-feather="user" class="feather-icon"></i>
                           <span class="hide-menu">User</span>
                        </a>
                    </li>
                @endif

                {{-- MATERI --}}
                <li class="sidebar-item">
                    <a class="sidebar-link 
                        {{ request()->routeIs('admin.materi.index') || request()->routeIs('author.materi.index') ? 'active' : '' }}"
                        href="{{ Auth::user()->role === 'admin' 
                            ? route('admin.materi.index') 
                            : route('author.materi.index') }}"
                        aria-expanded="false">
                        <i data-feather="book" class="feather-icon"></i>
                        <span class="hide-menu">Materi</span>
                    </a>
                </li>

                {{-- ESD DALAM KELAS --}}
                <li class="sidebar-item">
                    <a class="sidebar-link 
                        {{ request()->routeIs('admin.esd.index') || request()->routeIs('author.esd.index') ? 'active' : '' }}"
                        href="{{ Auth::user()->role === 'admin' 
                            ? route('admin.esd.index') 
                            : route('author.esd.index') }}"
                        aria-expanded="false">
                        <i data-feather="book-open" class="feather-icon"></i>
                        <span class="hide-menu">ESD Dalam Kelas</span>
                    </a>
                </li>

                {{-- TOMBOL KE HOMEPAGE (NEW TAB) --}}
                <li class="sidebar-item mt-3">
                    <a href="{{ url('/') }}" target="_blank" class="btn btn-primary w-100 d-flex align-items-center justify-content-center" style="gap: 6px;">
                        <i data-feather="external-link" class="feather-icon"></i>
                        <span>Kunjungi Homepage</span>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>
