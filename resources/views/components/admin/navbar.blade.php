<header class="header py-0 mt-3 mb-4">
    <div class="container-fluid border-bottom px-4">

        <!-- Sidebar Toggle -->
        <button class="header-toggler" type="button"
            onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"
            style="margin-inline-start: -14px">
            <i class="fa-solid fa-bars fs-5"></i>
        </button>

        <ul class="header-nav">

            <!-- Theme Dropdown -->
            <li class="nav-item dropdown">
                <button class="btn btn-link nav-link py-2 px-2 d-flex align-items-center" type="button"
                    data-coreui-toggle="dropdown" aria-expanded="false">

                    <i class="fa-solid fa-circle-half-stroke fs-5 text-body-secondary"></i>

                </button>

                <ul class="dropdown-menu dropdown-menu-end" style="--cui-dropdown-min-width: 8rem">

                    <li>
                        <button class="dropdown-item d-flex align-items-center" type="button"
                            data-coreui-theme-value="light">
                            <i class="fa-solid fa-sun me-3"></i>
                            Light
                        </button>
                    </li>

                    <li>
                        <button class="dropdown-item d-flex align-items-center" type="button"
                            data-coreui-theme-value="dark">
                            <i class="fa-solid fa-moon me-3"></i>
                            Dark
                        </button> 
                    </li>

                </ul>
            </li>

            <li class="nav-item py-1">
                <div class="vr h-100 mx-2 text-body text-opacity-75"></div>
            </li>

            <!-- User Dropdown -->
            <li class="nav-item dropdown">

                <a class="nav-link d-flex align-items-center gap-2 py-0 pe-0" data-coreui-toggle="dropdown"
                    href="#" role="button" aria-expanded="false">

                    <div class="avatar avatar-md">
                        <img class="avatar-img" src="{{ asset('images/profile-img.png') }}"
                            alt="{{ Auth::user()->name }}">
                    </div>

                    <span class="fw-semibold">
                        Hi, {{ Auth::user()->name }}
                    </span>

                    <i class="fa-solid fa-chevron-down small"></i>

                </a>

                <div class="dropdown-menu dropdown-menu-end pt-0">

                    <div class="dropdown-header bg-body-tertiary text-center py-3">
                        <div class="fw-bold">{{ Auth::user()->name }}</div>
                        <small class="text-body-secondary">
                            {{ Auth::user()->email }}
                        </small>
                    </div>

                    <a class="dropdown-item" href="#">
                        <i class="fa-solid fa-user-gear me-2"></i>
                        Profile
                    </a>

                    <a class="dropdown-item" href="#">
                        <i class="fa-solid fa-gear me-2"></i>
                        Settings
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item border-0 bg-transparent text-start w-100">
                            <i class="fa-solid fa-right-from-bracket me-2"></i>
                            Logout
                        </button>
                    </form>

                </div>

            </li>

        </ul>

    </div>
</header>
