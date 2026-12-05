<!-- Sidebar -->
<nav id="sidebar" class="bg-secondary">
    <!-- Main Navigation -->
    <div class="px-2 py-4">
        <div class="d-flex align-items-center mb-4">
            <i class="fas {{ auth()->user()->role->name === 'admin' ? 'fa-shield-alt' : 'fa-id-card' }} text-primary me-2"></i>
            <h6 class="text-white mb-0 text-uppercase fw-bold">{{ __(auth()->user()->role->name === 'admin' ? 'messages.admin_panel' : 'messages.agent_panel') }}</h6>
        </div>
        <ul class="list-unstyled mb-0 ">
            <li class="mb-2">
                <a href="{{ route(auth()->user()->role->name . '.dashboard') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.dashboard') }}</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route(auth()->user()->role->name . '.cars.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('*.cars.*') ? 'active' : '' }}">
                    <i class="fas fa-car mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.cars') }}</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route(auth()->user()->role->name . '.reservations.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('*.reservations.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.reservations') }}</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route(auth()->user()->role->name . '.rentals.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('*.rentals.*') ? 'active' : '' }}">
                    <i class="fas fa-key mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.rentals') }}</span>
                </a>
            </li>

            @if(auth()->user()->role->name === 'admin')
            <!-- Analytics & Reports Section -->
         
            <li class="mb-2">
                <a href="{{ route('admin.reports.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.reports_analytics') }}</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('admin.blog.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                    <i class="fas fa-blog mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.blog') }}</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('admin.activity-logs.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                    <i class="fas fa-history mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.activity_logs') }}</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('admin.notifications.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                    <i class="fas fa-bell mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.notifications') }}</span>
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <span class="badge text-white bg-danger rounded-pill ms-2">
                            {{ auth()->user()->unreadNotifications->count() }}
                        </span>
                    @endif
                </a>
            </li>

            <!-- Management Section -->
          
            <li class="mb-2">
                <a href="{{ route('admin.users.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.users') }}</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('admin.categories.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.categories') }}</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('admin.maintenances.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.maintenances.*') ? 'active' : '' }}">
                    <i class="fas fa-wrench mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.maintenance') }}</span>
                </a>
            </li>

            <!-- System Section -->
           
            <li class="mb-2">
                <a href="{{ route('admin.settings.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="fas fa-cog mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.settings') }}</span>
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('admin.pages.index') }}" 
                   class="sidebar-link py-2 rounded {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt mx-3"></i>
                    <span class="sidebar-text">{{ __('messages.pages') }}</span>
                </a>
            </li>
            @endif

            <!-- Logout Section -->
           
            <li class="mb-2">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-link text-danger w-100 text-start border-0 bg-transparent py-2 rounded">
                        <i class="fas fa-sign-out-alt mx-3"></i>
                        <span class="sidebar-text">{{ __('messages.logout') }}</span>
                    </button>
                </form>
            </li>
        </ul>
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
        background: var(--primary);
    }

    .sidebar-link.active {
        color: #fff;
        background: var(--primary);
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

    .badge {
        font-size: 0.7rem;
        padding: 0.25em 0.6em;
    }
</style> 