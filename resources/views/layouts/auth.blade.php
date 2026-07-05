<!DOCTYPE html>
<html lang="mn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HolbooWeb - Auth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    body {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .auth-wrapper {
        width: 100%;
        max-width: 1100px;
    }

    .login-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0, 0, 0, .25);
    }

    .left-panel {
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        color: #fff;
        padding: 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .right-panel {
        background: #fff;
        padding: 60px;
    }

    .form-control {
        height: 50px;
        border-radius: 12px;
    }

    .form-control:focus {
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .2);
        border-color: #2563eb;
    }

    .btn-auth {
        height: 50px;
        border-radius: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-auth:hover {
        transform: translateY(-2px);
    }

    a {
        text-decoration: none;
    }
    </style>

</head>

<body>

    <div class="auth-wrapper">
        @yield('content')
    </div>

</body>

</html>