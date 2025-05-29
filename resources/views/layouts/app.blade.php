<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', setting('site_name', 'Royal Cars'))</title>
    <meta name="description" content="@yield('meta_description', setting('meta_description'))">
    <meta name="keywords" content="{{ setting('meta_keywords') }}">
    
    @include('layouts.links')
    
    <style>
        #sidebar {
            min-height: 100vh;
            width: 250px;
            transition: all 0.3s;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }
        
        #sidebar.collapsed {
            margin-left: -250px;
        }

        #sidebar.collapsed .sidebar-text,
        #sidebar.collapsed hr,
        #sidebar.collapsed h4 {
            display: none;
        }

        #sidebar.collapsed .p-4 {
            padding: 1rem 0.5rem !important;
        }

        #sidebar.collapsed .sidebar-link {
            text-align: center;
            padding: 10px 5px;
        }

        #sidebar.collapsed i {
            margin: 0 !important;
            font-size: 1.25rem;
        }
        
        #content {
            width: calc(100% - 250px);
            min-height: 100vh;
            transition: all 0.3s;
            margin-left: 250px;
        }
        
        #content.collapsed {
            width: 100%;
            margin-left: 0;
        }
        
        .sidebar-link {
            padding: 10px 15px;
            color: #ffffff;
            text-decoration: none;
            display: block;
            transition: 0.3s;
            white-space: nowrap;
            overflow: hidden;
        }
        
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }
        
        .sidebar-link.active {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .sidebar-toggle {
            position: fixed;
            left: 250px;
            top: 15px;
            transition: all 0.3s;
            z-index: 1000;
        }

        .sidebar-toggle.collapsed {
            left: 70px;
        }
        
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -250px;
            }
            
            #sidebar.active {
                margin-left: 0;
            }
            
            #content {
                width: 100%;
                margin-left: 0;
            }
            
            #content.active {
                width: calc(100% - 250px);
                margin-left: 250px;
            }

            .sidebar-toggle {
                left: 15px;
            }

            .sidebar-toggle.active {
                left: 250px;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        @include('layouts.sidebar')

        <!-- Content -->
        <div id="content">
            <!-- Main Navbar -->
            <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <!-- Left Side - Sidebar Toggle -->
                        <button type="button" id="sidebarToggle" class="btn btn-dark d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-bars"></i>
                        </button>

                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="container-fluid py-3">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('content');
        const sidebarToggle = document.getElementById('sidebarToggle');

        // Handle sidebar toggle
        sidebarToggle.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                // Mobile behavior
                sidebar.classList.toggle('active');
                content.classList.toggle('active');
            } else {
                // Desktop behavior
                sidebar.classList.toggle('collapsed');
                content.classList.toggle('collapsed');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('active');
                content.classList.remove('active');
            }
        });
    </script>
    @include('layouts.scripts')
    @yield('scripts')
</body>
</html> 