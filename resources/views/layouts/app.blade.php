<!DOCTYPE html>
<html lang="mn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holboo Web</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .navbar {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
        }

        .nav-link {
            font-weight: 500;
            margin: 0 10px;
        }

        .contact-btn {
            background: #0d6efd;
            color: white;
            border-radius: 5px;
            padding: 10px 20px;
            text-decoration: none;
        }

        .hero {
            padding: 120px 0;
            background: #f8f9fa;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand fw-bold text-primary" href="/">
                AmarEra LLC
            </a>

            <!-- Mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">

                <!-- Categories -->
                <!-- <div class="dropdown me-3">
                <button class="btn btn-outline-primary dropdown-toggle"
                        data-bs-toggle="dropdown">
                    ☰ Категори
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Камер</a></li>
                    <li><a class="dropdown-item" href="#">Домофон</a></li>
                    <li><a class="dropdown-item" href="#">Сүлжээ</a></li>
                    <li><a class="dropdown-item" href="#">Дохиолол</a></li>
                </ul>
            </div> -->

                <!-- Search (center like Amazon) -->
                <form class="d-flex flex-grow-1 mx-3">
                    <input class="form-control search-box" type="search" placeholder="Бүтээгдэхүүн, бренд хайх...">
                    <button class="btn btn-primary ms-2">
                        🔍
                    </button>
                </form>

                <!-- Right side -->
                <ul class="navbar-nav ms-auto align-items-center">

                    <!-- Login -->
                    <li class="nav-item me-3">
                        <a class="btn btn-outline-primary" href="/login">
                            👤 Нэвтрэх
                        </a>
                    </li>

                    <!-- Cart -->
                    <li class="nav-item">
                        <a class="btn btn-primary position-relative" href="/cart">
                            🛒
                            <span class="position-absolute top-0 start-100 translate-middle badge bg-danger">
                                0
                            </span>
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>