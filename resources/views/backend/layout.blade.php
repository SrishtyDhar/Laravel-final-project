@include('sweetalert2::index')
<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard - E-commerce</title>


    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <style>
        /* Background Gradient */
        body {
            background: linear-gradient(to right, #e3f2fd, #ffffff);
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #1565c0, #0d47a1);
            color: #fff;
            padding-top: 20px;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.15);
        }

        .sidebar h4 {
            color: #fff;
            font-weight: 600;
        }

        .sidebar a {
            color: #bbdefb;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            font-weight: 500;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            padding-left: 28px;
        }

        /* Products Dropdown Button */
        .sidebar-dropdown-btn {
            width: 100%;
            background: none;
            border: none;
            color: #bbdefb;
            text-align: left;
            padding: 12px 20px;
            font-weight: 500;
            display: block;
            cursor: pointer;
            transition: 0.3s;
        }

        .sidebar-dropdown-btn:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            padding-left: 28px;
        }

        .sidebar-dropdown-btn.active {
            background: #0d6efd;
            color: #fff !important;
            font-weight: 600;
        }

        /* Rotating arrow */
        .sidebar-dropdown-btn i {
            transition: 0.3s;
        }

        .sidebar-dropdown-btn.active i {
            transform: rotate(180deg);
        }

        /* Dropdown content */
        .sidebar-dropdown-content {
            display: none;
            flex-direction: column;
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-dropdown-content a {
            padding: 10px 30px;
            display: block;
            color: #bbdefb;
            text-decoration: none;
            font-size: 15px;
        }

        .sidebar-dropdown-content a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
        }


        /* Content area */
        .content {
            margin-left: 260px;
        }

        /* Topbar */
        .topbar {
            background: #ffffffc9;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 25px;
            border-bottom: 1px solid #d1e3ff;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.07);
            backdrop-filter: blur(6px);
        }

        /* Profile Image */
        .profile-img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #1565c0;
        }

        /* Dropdown items */
        .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .dropdown-item:hover {
            background: #e3f2fd;
        }

        .sidebar a.active {
            background: #0d6efd;
            color: #fff !important;
            font-weight: 600;
        }

        .sidebar-dropdown-content a {
            position: relative;
            padding-left: 38px;
            /* space for dot */
        }

        .sidebar-dropdown-content a.active::before {
            content: "";
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 8px;
            height: 8px;
            background-color: #fff;
            border-radius: 50%;
        }

        .sidebar-dropdown-content a.active {
            background: rgba(255, 255, 255, 0.01);
            color: #fff !important;
            font-weight: 600;
        }
    </style>
    @stack('backend_css')
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center mb-4">Admin</h4>

        <a href="/admin/dashboard">Dashboard</a>

        <a href="{{ route('dashboard.category.index') }}"
            class="{{ Route::is('dashboard.category.index') || Route::is('dashboard.category.show') ? 'active' : '' }}">
            Category
        </a>

        <!-- Products Dropdown -->
        <div class="dropdown">
            <button
                class="sidebar-dropdown-btn 
                {{ Route::is('dashboard.product.*') ? 'active' : '' }}">
                Product +
                <i class="bi bi-chevron-down float-end"></i>
            </button>


            <div class="sidebar-dropdown-content">
                <a href="{{ route('dashboard.product.index') }}"
                    class="{{ Route::is('dashboard.product.index') ? 'active' : '' }}">
                    Add Product
                </a>
                <a href="{{ route('dashboard.product.show') }}"
                    class="{{ Route::is('dashboard.product.show') ? 'active' : '' }}">
                    Show Products
                </a>
                <a href="{{ route('dashboard.product.image') }}"
                    class="{{ Route::is('dashboard.product.image') ? 'active' : '' }}">
                    Image Uploads
                </a>
                <a href="{{ route('dashboard.product.image.show') }}"
                    class="{{ Route::is('dashboard.product.image.show') ? 'active' : '' }}">
                    Show Images
                </a>
                <a href="{{ route('dashboard.dashboard.orders.index') }}"
                    class="{{ Route::is('dashboard.dashboard.orders.index') ? 'active' : '' }}">
                    Orders
                </a>
            </div>
        </div>



    </div>


    <!-- Main content -->
    <div class="content">

        <!-- TOP BAR -->
        <div class="topbar">

            <!-- Profile Dropdown -->
            <div class="dropdown">
                <a class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" href="#"
                    role="button" data-bs-toggle="dropdown">

                    <!-- Avatar -->
                    <img src="{{ Auth::user()->image ? env('APP_URL') . '/storage/profile/' . Auth::user()->image : 'https://api.dicebear.com/9.x/initials/svg?seed=' . Auth::user()->name }}"
                        class="profile-img me-2">

                    <!-- Username -->
                    <span>{{ Auth::user()->name ?? 'Admin' }}</span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end">

                    <img class="text-center"
                        src="https://api.dicebear.com/9.x/initials/svg?seed={{ Auth::user()->name }}"
                        class="profile-img me-2">

                    <li><a class="dropdown-item" href="{{ route('dashboard.profile.index') }}">My Profile</a></li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <!-- Laravel logout -->
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit">Logout</button>
                        </form>
                    </li>

                </ul>
            </div>
        </div>

        <!-- Yield dashboard content -->
        @yield('backend_content')



    </div>

    <!-- jQuery Required -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('backend_js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const dropdownBtn = document.querySelector(".sidebar-dropdown-btn");
            const dropdownContent = document.querySelector(".sidebar-dropdown-content");

            dropdownBtn.addEventListener("click", function() {
                this.classList.toggle("active");

                if (dropdownContent.style.display === "block") {
                    dropdownContent.style.display = "none";
                } else {
                    dropdownContent.style.display = "block";
                }
            });

            // Auto-open if a products route is active
            @if (Route::is('dashboard.product.*'))
                dropdownBtn.classList.add('active');
                dropdownContent.style.display = "block";
            @endif


        });
    </script>

</body>

</html>
