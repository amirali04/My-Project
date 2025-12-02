<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart University Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Gradient Hero Section */
        .hero {
            background: linear-gradient(to right, #1e3c72, #2a5298);
            color: white;
            padding: 120px 0;
            text-align: center;
        }

        /* Feature Card Hover */
        .feature-card {
            transition: all 0.3s ease-in-out;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 10px 20px rgba(0,0,0,0.1);
        }

        /* Footer */
        footer {
            background: #1e3c72;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#">🎓 Smart University Portal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                <li class="nav-item"><a class="nav-link" href="auth.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1 class="display-4 fw-bold">Exam & Summer Course Registration Made Easy</h1>
        <p class="lead mt-3">Register online for exams and short courses without paperwork.<br>Streamlined, secure, and simple.</p>
        <div class="mt-4">
            <a href="auth.php" class="btn btn-primary px-4 py-2">Register Now</a>
            <a href="auth.php" class="btn btn-light px-4 py-2 ms-2">Login</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 text-center feature-card">
                    <div class="mb-3 fs-1">📝</div>
                    <h5 class="fw-bold">Exam Registration</h5>
                    <p class="text-muted">Register for upcoming exams with just a few clicks and get instant confirmation.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center feature-card">
                    <div class="mb-3 fs-1">📚</div>
                    <h5 class="fw-bold">Summer Courses</h5>
                    <p class="text-muted">Enroll in short courses to enhance your academic skills and boost your future.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center feature-card">
                    <div class="mb-3 fs-1">📊</div>
                    <h5 class="fw-bold">Dashboard Access</h5>
                    <p class="text-muted">Track your registrations, view updates, and manage activities in one place.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <p class="mb-0">© 2025 Smart University Portal. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
