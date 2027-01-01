<nav class="omni-navbar">

    <div class="container">

        <div class="nav-wrapper">

            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('images/omnivibe-logo-light.png') }}" alt="Omnivibe">
            </a>


            <ul class="nav-menu">

                <li>
                    <a href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li>
                    <a href="{{ route('frontend.posts') }}">
                        Posts
                    </a>
                </li>

                <li>
                    <a href="{{ route('frontend.categories') }}">
                        Categories
                    </a>
                </li>

                <li>
                    <a href="{{ route('about') }}">
                        About
                    </a>
                </li>

                <li>
                    <a href="{{ route('contact') }}">
                        Contact
                    </a>
                </li>

            </ul>


            <div class="nav-right">


                <button class="search-btn">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>


                @guest

                    <a href="{{ route('login') }}" class="login-btn">
                        Login
                    </a>


                    <a href="{{ route('register') }}" class="register-btn">
                        Join Omnivibe
                    </a>

                @endguest



                @auth

                    <div class="user-dropdown">


                        <button class="user-btn">

                            <i class="fa-solid fa-user"></i>

                            {{ auth()->user()->name }}

                            <i class="fa-solid fa-chevron-down"></i>

                        </button>



                        <div class="user-dropdown-menu">


                            {{-- Admin + Author --}}

                            @role('Admin|Author')
                                <a href="{{ route('dashboard') }}">
                                    <i class="fa-solid fa-gauge"></i>
                                    Dashboard
                                </a>
                            @endrole



                            {{-- Normal User --}}

                            <a href="#">
                                <i class="fa-solid fa-user-pen"></i>
                                Profile
                            </a>



                            {{-- Author Only --}}

                            @role('Author')
                                <a href="#">
                                    <i class="fa-solid fa-file-lines"></i>
                                    My Posts
                                </a>
                            @endrole



                            {{-- Admin Only --}}

                            @role('Admin')
                                <a href="#">
                                    <i class="fa-solid fa-users"></i>
                                    Users
                                </a>


                                <a href="#">
                                    <i class="fa-solid fa-layer-group"></i>
                                    Categories
                                </a>
                            @endrole



                            <form action="{{ route('logout') }}" method="POST">

                                @csrf

                                <button type="submit">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    Logout
                                </button>

                            </form>


                        </div>


                    </div>

                @endauth


            </div>

        </div>

    </div>

</nav>
