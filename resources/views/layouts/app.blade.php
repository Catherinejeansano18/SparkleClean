<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SparkleClean Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            /* This is a high-quality laundry image from Unsplash */
            background-image: url('#Jungeunyun #yunjungeun #thefabulouslaundryofmarigold #korean #laundry #apricotmayor #clean #ghibli #peacefulldrawing #lafabuleuse laveriedemarigold_.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
        }

        /* This makes your content cards pop against the image */
        .card {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(5px);
        }
    </style>
</head>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">✨ SparkleClean</a>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                @if (!Request::is('login') && !Request::is('register') && !Request::is('/'))
                    <li class="nav-item"><a class="nav-link" href="/orders">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/orders/create">New Order</a></li>
                @endif
            </ul>

            <ul class="navbar-nav ms-auto">
                @if (Request::is('login') || Request::is('register') || Request::is('/'))
                    <li class="nav-item">
                        <a class="nav-link text-white" href="/login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm ms-lg-2" href="/register">Register</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>
