<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Provider Register</title>

    <!-- Bootstrap -->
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
            color: #2563eb;
            font-size: 24px;
        }

        .card-box {
            max-width: 900px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
        }

        .title {
            text-align: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: bold;
            margin-top: 25px;
        }

        /* BUTTON SELECT STYLE (seperti gambar) */
        .option-btn {
            border: 1px solid #ddd;
            padding: 10px 15px;
            border-radius: 10px;
            cursor: pointer;
            display: inline-block;
            margin: 5px;
            transition: 0.2s;
        }

        .option-btn.active {
            border-color: #3b82f6;
            background-color: #e0edff;
            color: #2563eb;
            font-weight: 500;
        }

        .hidden-checkbox {
            display: none;
        }

        /* Upload box */
        .upload-box {
            border: 2px dashed #ccc;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            margin-top: 10px;
        }

        .submit-btn {
            background: linear-gradient(to right, #3b82f6, #2563eb);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 10px;
            width: 100%;
            margin-top: 20px;
        }

        .btn-register {
            background-color: #2563eb;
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
        <a href="{{ route('login') }}" class="me-3 text-dark">Login</a>
        <a href="{{ route('login') }}" class="btn btn-register">Register</a>
    </div>
</nav>

<div class="card-box">

    <div class="title">
        <h4><b>Become an Energy Provider Partner</b></h4>
        <p class="text-muted">Join our marketplace and connect with businesses seeking renewable energy solutions</p>
    </div>

    <form action="{{ route('register.provider.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Company Info -->
        <div class="section-title">Company Information</div>

        <label>Company Name *</label>
        <input type="text" name="company_name" class="form-control mb-3">

        <!-- Business Type -->
        <label>Business Type *</label><br>

        @php
            $businessTypes = ['Solar Panel Installation', 'Biogas Systems', 'Battery Storage', 'Wind Energy', 'Energy Consultant', 'General Contractor'];
        @endphp

        @foreach($businessTypes as $type)
            <label class="option-btn">
                <input type="checkbox" name="business_type[]" value="{{ $type }}" class="hidden-checkbox">
                {{ $type }}
            </label>
        @endforeach

        <!-- Service Area -->
        <div class="section-title">Service Coverage</div>

        <label>Service Areas *</label><br>

        @php
            $areas = ['Jakarta', 'Bogor', 'Depok', 'Tangerang', 'Bekasi', 'Bandung', 'Semarang', 'Surabaya', 'Yogyakarta', 'Nationwide'];
        @endphp

        @foreach($areas as $area)
            <label class="option-btn">
                <input type="checkbox" name="service_areas[]" value="{{ $area }}" class="hidden-checkbox">
                {{ $area }}
            </label>
        @endforeach

        <!-- Contact -->
        <div class="section-title">Contact Information</div>

        <label>Email Address *</label>
        <input type="email" name="email" class="form-control mb-2">

        <label>WhatsApp Number</label>
        <input type="text" name="whatsapp" class="form-control mb-3">

        <!-- Portfolio -->
        <div class="section-title">Portfolio</div>

        <div class="upload-box">
            <p class="text-muted">Upload images of your past projects (Optional)</p>
            <input type="file" name="portfolio[]" multiple>
        </div>

        <!-- Agreement -->
        <div class="form-check mt-3">
            <input class="form-check-input" type="checkbox" required>
            <label class="form-check-label">
                I agree to the terms & conditions
            </label>
        </div>

        <button class="submit-btn">Submit Application →</button>

    </form>

</div>

<!-- SCRIPT biar tombol jadi biru saat diklik -->
<script>
    document.querySelectorAll('.hidden-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function () {
        let label = this.parentElement;

        if (this.checked) {
            label.classList.add('active');
        } else {
            label.classList.remove('active');
        }
    });
});
</script>

</body>
</html>