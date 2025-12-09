<aside class="left-sidebar">
    <!-- Desplazamiento del sidebar-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="/" class="text-nowrap logo-img">
            <img src="/assets/images/logos/skylink.png" width="180" alt="" />
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
            </div>
        </div>
    <!-- Navegación del sidebar-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Inicio</span>
                </li>
                @if ( Auth::user()->role_id == 1)
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="/" aria-expanded="false">
                            <span>
                                <i class="ti ti-layout-dashboard"></i>
                            </span>
                            <span class="hide-menu">Tablero</span>
                        </a>
                    </li>
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">USUARIOS</span>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="/users/create" aria-expanded="false">
                        <span>
                            <i class="ti ti-user-plus"></i>
                        </span>
                        <span class="hide-menu">Nuevo usuario</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="/users/index" aria-expanded="false">
                        <span>
                            <i class="ti ti-list"></i>
                        </span>
                        <span class="hide-menu">Lista de usuarios</span>
                        </a>
                    </li>
                    @elseif(Auth::user()->role_id == 3)
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="/users/show/{{Auth::user()->uuid}}" aria-expanded="false">
                            <span>
                                <i class="ti ti-layout-dashboard"></i>
                            </span>
                            <span class="hide-menu">Inicio</span>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    <!-- Fin de la navegación del sidebar -->
    </div>
    <!-- Fin del desplazamiento del sidebar-->
</aside>
