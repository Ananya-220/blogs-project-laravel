<div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">

    <div class="sidebar-header border-bottom">

        <div class="sidebar-brand me-auto">
            <img class="sidebar-brand-full" src="{{ asset('images/omnivibe-logo-dark.png') }}" width="220" height="49"
                alt="Omnivibe">

            <img class="sidebar-brand-narrow" src="{{ asset('images/omnivibe-logo-light.png') }}" width="32"
                height="32" alt="Omnivibe">
        </div>

        <button class="btn-close d-lg-none" type="button" data-coreui-theme="dark" aria-label="Close"
            onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()">
        </button>

    </div>

    <ul class="sidebar-nav" data-coreui="navigation" data-simplebar>

        <li class="nav-title">HOME</li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fa-solid fa-house me-5"></i>
                Dashboard
            </a>
        </li>


        <li class="nav-title">CONTENT</li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}" href="{{ route('posts.index') }}">
                <i class="fa-solid fa-newspaper me-5"></i>
                Posts
            </a>
        </li>


        @can('view categories')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('category.*') ? 'active' : '' }}"
                    href="{{ route('category.index') }}">
                    <i class="fa-solid fa-folder-open me-5"></i>
                    Categories
                </a>
            </li>
        @endcan


        @can('view comments')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('comments.*') ? 'active' : '' }}"
                    href="{{ route('comments.index') }}">
                    <i class="fa-solid fa-comments me-5"></i>
                    Comments
                </a>
            </li>
        @endcan


        @can('view users')
            <li class="nav-title">MANAGEMENT</li>
            
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="fa-solid fa-users me-5"></i>
                    Users
                </a>
            </li>
        @endcan


        @can('view roles')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}">
                    <i class="fa-solid fa-user-shield me-5"></i>
                    Roles & Permissions
                </a>
            </li>
        @endcan



        <li class="nav-title">SYSTEM</li>


        <li class="nav-item">
            <a class="nav-link" href="">
                <i class="fa-solid fa-gear me-5"></i>
                Settings
            </a>
        </li>


        <li class="nav-item">
            <a class="nav-link" href="">
                <i class="fa-solid fa-user-gear me-5"></i>
                Profile
            </a>
        </li>

    </ul>

</div>
