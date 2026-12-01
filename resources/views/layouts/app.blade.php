<!doctype html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>HALCON Order Management System</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

</head>

<body style="background:#f4f7f6; min-height:100vh; display:flex; flex-direction:column;">

<div id="app" style="flex:1;">

    <nav
        class="navbar navbar-expand-md shadow"
        style="
            background: linear-gradient(90deg,#13352a,#1f5543);
            padding-top:15px;
            padding-bottom:15px;
        "
    >

        <div class="container">

            <a
                href="{{ url('/home') }}"
                style="
                    text-decoration:none;
                "
            >

                <div
                    style="
                        font-size:34px;
                        font-weight:900;
                        color:black;
                        line-height:1;
                    "
                >
                    HALCON
                </div>

                <div
                    style="
                        font-size:14px;
                        color:black;
                    "
                >
                    Logistics Management System
                </div>

            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="{{ __('Toggle navigation') }}"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div
                class="collapse navbar-collapse"
                id="navbarSupportedContent"
            >

                <ul class="navbar-nav me-auto">
                </ul>

                <ul class="navbar-nav ms-auto">

                    @guest

                        @if (Route::has('login'))

                            <li class="nav-item">

                                <a
                                    href="{{ route('login') }}"
                                    style="
                                        color:black;
                                        text-decoration:none;
                                        font-size:18px;
                                        font-weight:bold;
                                    "
                                >
                                    Login
                                </a>

                            </li>

                        @endif

                    @else

                        <li class="nav-item dropdown">

                            <a
                                id="navbarDropdown"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false"
                                v-pre
                                style="
                                    color:white;
                                    text-decoration:none;
                                    font-size:18px;
                                    font-weight:bold;
                                "
                            >

                                {{ Auth::user()->name }}

                            </a>

                            <div
                                class="dropdown-menu dropdown-menu-end"
                                aria-labelledby="navbarDropdown"
                            >

                                <a
                                    class="dropdown-item"
                                    href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();"
                                >
                                    Logout
                                </a>

                                <form
                                    id="logout-form"
                                    action="{{ route('logout') }}"
                                    method="POST"
                                    class="d-none"
                                >
                                    @csrf
                                </form>

                            </div>

                        </li>

                    @endguest

                </ul>

            </div>

        </div>

    </nav>

    <main class="py-4">

        @yield('content')

    </main>

</div>

<footer
    style="
        background:#13352a;
        color:white;
        text-align:center;
        padding:12px;
        font-size:14px;
    "
>

    Diseño de Aplicaciones Web | Juan de Dios Guzman Isaias

</footer>

</body>

</html>