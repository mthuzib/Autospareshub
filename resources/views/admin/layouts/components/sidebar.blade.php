<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route('admin.dashboard') }}" class="b-brand text-primary">
                <h4>AUTOSPARES HUB</h4>
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item">
                    <a href="{{ route('admin.dashboard') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>

                <!-- BUSINESS -->
                <li class="pc-item pc-caption">
                    <label>Business</label>
                </li>
                <li class="pc-item">
                    <a href="{{ route('admin.businesses.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-building-store"></i></span>
                        <span class="pc-mtext">Business Management</span>
                    </a>
                </li>

                <!-- USER MANAGEMENT -->
                <li class="pc-item pc-caption">
                    <label>User Management</label>
                </li>
                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-users"></i></span>
                        <span class="pc-mtext">User Management</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('admin.users.index') }}">All Users</a>
                        </li>
                    </ul>
                </li>

                <!-- SYSTEM MANAGEMENT -->
                <li class="pc-item pc-caption">
                    <label>System Management</label>
                </li>
                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-settings"></i></span>
                        <span class="pc-mtext">System Management</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('admin.index') }}">All Admins</a>
                        </li>
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('admin.create') }}">Create Admin</a>
                        </li>
                    </ul>
                </li>

                <!-- PRODUCTS -->
                <li class="pc-item pc-caption">
                    <label>Products</label>
                </li>
                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-package"></i></span>
                        <span class="pc-mtext">Product Management</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('admin.products.create') }}">Create Product</a>
                        </li>
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('admin.products.index') }}">View Products</a>
                        </li>
                    </ul>
                </li>
                <!-- CATEGORIES -->
                <li class="pc-item pc-caption">
                    <label>Categories</label>
                </li>
                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-category"></i></span>
                        <span class="pc-mtext">Category Management</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('admin.categories.index') }}">All Categories</a>
                        </li>
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('admin.categories.create') }}">Create Category</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
