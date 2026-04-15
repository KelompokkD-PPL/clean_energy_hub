<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Company - Clean Energy Hub</title>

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
            color: #16a34a;
            font-size: 24px;
        }

        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .form-title {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-green {
            background-color: #22c55e;
            color: white;
        }

        .btn-green:hover {
            background-color: #16a34a;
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
        <a href="{{ route('login') }}" class="me-3 text-dark">Login</a>
        <a class="btn btn-register">Register</a>
        <!-- <button class="btn btn-register">Register</button> -->
    </div>
</nav>

<!-- Form -->
<div class="form-container">
    <h3 class="form-title"><b>Company Registration</b></h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Company Name *</label>
            <input type="text" name="company_name" class="form-control" placeholder="Enter company name">
        </div>

        <div class="mb-3">
            <label class="form-label">Business Location *</label>
            <input type="text" name="business_location" class="form-control" placeholder="Enter location">
        </div>

        <div class="mb-3">
            <label class="form-label">Industry Type *</label>
            <select name="industry_type" id="industrySelect" class="form-select" onchange="toggleOtherInput()">
                <option value="">-- Select Industry --</option>
                <option value="Manufacturing">Manufacturing</option>
                <option value="Retail">Retail</option>
                <option value="Agriculture">Agriculture</option>
                <option value="Hospitality">Hospitality</option>
                <option value="Technology">Technology</option>
                <option value="Other">Other</option>
            </select>
                <!-- Input manual (hidden dulu) -->
            <input type="text"
                    name="industry_other"
                    id="otherInput"
                    class="form-control mt-2"
                    placeholder="Enter your industry"
                    style="display: none;">
        </div>

        <div class="mb-3">
            <label class="form-label">Average Monthly Electricity Usage (kWh) *</label>
            <input type="number"
                    name="electricity_usage"
                    class="form-control"
                    placeholder="e.g. 5000"
                    min="0"
                    step="1">
        </div>

        <small class="text-muted">
            Check your electricity bill for this information
        </small>

        <button type="submit" class="btn btn-green w-100">
            Create Account
        </button>
    </form>
</div>

<script>
function toggleOtherInput() {
    var select = document.getElementById("industrySelect");
    var otherInput = document.getElementById("otherInput");

    if (select.value === "Other") {
        otherInput.style.display = "block";
    } else {
        otherInput.style.display = "none";
        otherInput.value = "";
    }
}
</script>

</body>
</html>