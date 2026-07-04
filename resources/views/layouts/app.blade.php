<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holboo Web</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .navbar{
            background:#fff;
            box-shadow:0 2px 10px rgba(0,0,0,.08);
        }

        .navbar-brand{
            font-size:24px;
            font-weight:bold;
        }

        .nav-link{
            font-weight:500;
            margin:0 10px;
        }

        .contact-btn{
            background:#0d6efd;
            color:white;
            border-radius:5px;
            padding:10px 20px;
            text-decoration:none;
        }

        .hero{
            padding:120px 0;
            background:#f8f9fa;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="navbar-brand" href="/">
            HOLBOO WEB
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Нүүр</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/brands">Брэндүүд</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Категори</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Үйлчилгээ</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Холбоо барих</a>
                </li>
            </ul>

            <a href="#" class="contact-btn">
                Холбогдох
            </a>

        </div>
    </div>
</nav>

@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>