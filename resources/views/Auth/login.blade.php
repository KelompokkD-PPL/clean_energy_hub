<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clean Energy Hub</title>

    <!-- Bootstrap (WAJIB, ini yang bikin styling muncul) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7f6;
        }

        .navbar {
            background-color: white;
            padding: 15px 40px;
        }

        .logo {
            font-weight: bold;
            color: #16a34a;
            font-size: 24px;
        }

        .hero {
            text-align: center;
            padding: 60px 20px;
        }

        .card-box {
            border-radius: 15px;
            padding: 60px;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0);
            transition: 0.3s;
        }

        .card-box:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .green {
            background: #22c55e;
        }

        .blue {
            background: #3b82f6;
        }

        .btn-register {
            background-color: #22c55e;
            color: white;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar d-flex justify-content-between align-items-center">
    <div class="logo">🌱 Clean Energy Hub</div>

    <div>
        <a href="{{ route('home') }}" class="me-3 text-dark">Home</a>
        <!-- <a class="me-3 text-dark">Home</a> -->
        <a class="me-3 text-dark">Solutions</a>
        <a class="me-3 text-dark">Partners</a>
        <a class="me-3 text-dark">Articles</a>
        <button class="btn btn-register">Login</button>
        <a class="me-3 text-dark">Register</a>
    </div>
</nav>

<!-- Hero -->
<div class="hero">
    <h2><b>Create Your Account</b></h2>
    <p class="text-muted">Join Clean Energy Hub and start your sustainability journey</p>

    <div class="container mt-5">
        <div class="row justify-content-center">

            <!-- Card 1 -->
            <div class="col-md-4 m-2 card-box text-start">
                <div class="icon-box green">🏢</div>
                <h4><b>UMKM / Company</b></h4>
                <p class="text-muted">
                    Find renewable energy solutions tailored for your business.
                    Get personalized recommendations and connect with certified providers.
                </p>
                <a href="{{ route('register') }}" class="text-success fw-bold">
                    Get Started →
                </a>
            </div>

            <!-- Card 2 -->
            <div class="col-md-4 m-2 card-box text-start">
                <div class="icon-box blue">⚡</div>
                <h4><b>Energy Technology Provider</b></h4>
                <p class="text-muted">
                    Join our marketplace as a certified provider.
                    Offer your solar, biogas, or battery solutions to businesses looking for clean energy.
                </p>
                <a href="{{ route('register.provider') }}" class="text-primary fw-bold">
                    Register as Provider →
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>