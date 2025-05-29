<!-- Sidebar -->
<nav id="sidebar" class="bg-dark">


    <!-- Main Navigation -->
    <div class="p-4">
        <div class="d-flex align-items-center mb-4">
            <i class="fas {{ auth()->user()->role->name === 'admin' ? 'fa-shield-alt' : 'fa-id-card' }} text-primary me-2"></i>
            <h6 class="text-white mb-0 text-uppercase fw-bold">{{ auth()->user()->role->name === 'admin' ? 'Admin Panel' : 'Agent Panel' }}</h6>
        </div>
        <ul class="list-unstyled mb-0">
            <li class="mb-2">
                <a href="{{ route(auth()->user()->role->name . '.dashboard') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt mx-3"></i>
                    <span class="sidebar-text">Dashboard</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route(auth()->user()->role->name . '.cars.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('*.cars.*') ? 'active' : '' }}">
                    <i class="fas fa-car mx-3"></i>
                    <span class="sidebar-text">Cars</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route(auth()->user()->role->name . '.reservations.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('*.reservations.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check mx-3"></i>
                    <span class="sidebar-text">Reservations</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route(auth()->user()->role->name . '.rentals.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('*.rentals.*') ? 'active' : '' }}">
                    <i class="fas fa-key mx-3"></i>
                    <span class="sidebar-text">Rentals</span>
                </a>
            </li>

            @if(auth()->user()->role->name === 'admin')
          
            <li class="mb-2">
                <a href="{{ route('admin.users.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users mx-3"></i>
                    <span class="sidebar-text">Users</span>
                </a>
            </li>

            <li class="mb-2">
                <a href="{{ route('admin.settings.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="fas fa-cog mx-3"></i>
                    <span class="sidebar-text">Settings</span>
                </a>
            </li>

            <li class="mb-2">
                <a href="{{ route('admin.maintenances.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.maintenances.*') ? 'active' : '' }}">
                    <i class="fas fa-wrench mx-3"></i>
                    <span class="sidebar-text">Maintenance</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('admin.pages.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt mx-3"></i>
                    <span class="sidebar-text">Pages</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('admin.categories.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="fas fa-tags mx-3"></i>
                    <span class="sidebar-text">Categories</span>
                </a>
            </li>
            @endif
            <!-- logout -->
            <li class="mt-4 pt-2 border-top border-secondary">
                <h6 class="text-muted text-uppercase small mb-3 fw-bold">Logout</h6>
            </li>
            <li class="mb-2">
                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="sidebar-link text-danger w-100 text-start border-0 bg-transparent py-2 rounded">
                        <i class="fas fa-sign-out-alt mx-3"></i>
                        <span class="sidebar-text">Logout</span>
                    </button>
                </form>
            </li>
            

        </ul>
    </div>

    </div>
</nav>

<style>
    .sidebar-link {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: all 0.3s;
        display: flex;
        align-items: center;
    }

    .sidebar-link:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.1);
        /* transform: translateX(5px); */
    }

    .sidebar-link.active {
        color: #fff;
        background: rgba(255, 255, 255, 0.1);
        border-left: 3px solid var(--bs-primary);
    }

    #sidebar.collapsed .sidebar-text {
        display: none;
    }

    #sidebar.collapsed .rounded-circle {
        width: 35px !important;
        height: 35px !important;
    }

    #sidebar.collapsed .badge {
        display: none;
    }
</style> 