<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
                <div class="nav-profile-image">
                    <img src="{{ asset('src/supervisor/assets/images/faces/face1.jpg') }}" alt="profile" />
                    <span class="login-status online"></span>
                </div>
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2">David Grey. H</span>
                    <span class="text-secondary text-small">Project Manager</span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/dashboard') }}"> {{-- Changed to Laravel route --}}
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false"
                aria-controls="ui-basic">
                <span class="menu-title">Basic UI Elements</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-crosshairs-gps menu-icon"></i>
            </a>
            <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/ui-features/buttons') }}">Buttons</a>
                        {{-- Changed to Laravel route --}}
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/ui-features/dropdowns') }}">Dropdowns</a>
                        {{-- Changed to Laravel route --}}
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/ui-features/typography') }}">Typography</a>
                        {{-- Changed to Laravel route --}}
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#icons" aria-expanded="false" aria-controls="icons">
                <span class="menu-title">Icons</span>
                <i class="mdi mdi-contacts menu-icon"></i>
            </a>
            <div class="collapse" id="icons">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/icons/font-awesome') }}">Font Awesome</a>
                        {{-- Changed to Laravel route --}}
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#forms" aria-expanded="false" aria-controls="forms">
                <span class="menu-title">Forms</span>
                <i class="mdi mdi-format-list-bulleted menu-icon"></i>
            </a>
            <div class="collapse" id="forms">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/forms/basic_elements') }}">Form Elements</a>
                        {{-- Changed to Laravel route --}}
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#charts" aria-expanded="false" aria-controls="charts">
                <span class="menu-title">Charts</span>
                <i class="mdi mdi-chart-bar menu-icon"></i>
            </a>
            <div class="collapse" id="charts">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/charts/chartjs') }}">ChartJs</a> {{-- Changed to Laravel route --}}
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#tables" aria-expanded="false" aria-controls="tables">
                <span class="menu-title">Tables</span>
                <i class="mdi mdi-table-large menu-icon"></i>
            </a>
            <div class="collapse" id="tables">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/tables/basic-table') }}">Basic table</a>
                        {{-- Changed to Laravel route --}}
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
                <span class="menu-title">User Pages</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-lock menu-icon"></i>
            </a>
            <div class="collapse" id="auth">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/samples/blank-page') }}"> Blank Page </a>
                        {{-- Changed to Laravel route --}}
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/samples/login') }}"> Login </a> {{-- Changed to Laravel route --}}
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/samples/register') }}"> Register </a>
                        {{-- Changed to Laravel route --}}
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/samples/error-404') }}"> 404 </a>
                        {{-- Changed to Laravel route --}}
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('pages/samples/error-500') }}"> 500 </a>
                        {{-- Changed to Laravel route --}}
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('docs/documentation') }}" target="_blank"> {{-- Changed to Laravel route --}}
                <span class="menu-title">Documentation</span>
                <i class="mdi mdi-file-document-box menu-icon"></i>
            </a>
        </li>
    </ul>
</nav>
