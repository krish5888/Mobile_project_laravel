
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Mobile Shopping')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        html, body {
            min-height: 100%;
            margin: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: 65px;
        }

        .navbar {
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
        }

        .navbar-brand {
            font-size: 23px;
            font-weight: bold;
        }

        .navbar .nav-link {
            font-weight: 500;
        }

        .navbar .nav-link:hover {
            color: #ffc107 !important;
        }

        main {
            flex: 1 0 auto;
            width: 100%;
        }

        footer {
            flex-shrink: 0;
            width: 100%;
            margin-top: auto;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

        <div class="container">

            <a class="navbar-brand" href="/mobiles">
                Mobile Shopping
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="/mobiles">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/brands">Brands</a>
                    </li>

                    @auth
                    <li class="nav-item">
                        <a class="nav-link" href="/mobiles/create">Add Mobile</a>
                    </li>
                    @endauth

                    <li class="nav-item">
                        <a class="nav-link" href="/cart">Cart</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/checkout">Checkout</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/orders">Orders</a>
                    </li>

                    @guest

                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-light btn-sm px-3 my-1"
                               href="{{ route('login') }}">
                                Login
                            </a>
                        </li>

                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-warning btn-sm px-3 my-1"
                               href="{{ route('register') }}">
                                Register
                            </a>
                        </li>

                    @endguest

                    @auth

                        <li class="nav-item">
                            <span class="nav-link text-warning">
                                Welcome, {{ auth()->user()->name }}
                            </span>
                        </li>

                        <li class="nav-item ms-lg-2">

                            <form action="{{ route('logout') }}" method="POST">

                                @csrf

                                <button type="submit"
                                        class="btn btn-danger btn-sm px-3 my-1">
                                    Logout
                                </button>

                            </form>

                        </li>

                    @endauth

                </ul>

            </div>

        </div>

    </nav>


    <main>

        <div class="container py-4">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following errors:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </div>

    </main>

    <footer class="bg-dark text-white text-center py-3">

        <div class="container">
            <p class="mb-0">
                © {{ date('Y') }} Mobile Shopping. All Rights Reserved.
            </p>

        </div>

    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
