<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About | Smart University Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: #fff;
      margin: 0;
      padding: 0;
    }

    /* Navbar */
    .navbar {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }
    .navbar-brand {
      font-weight: 700;
      color: #fff !important;
    }
    .nav-link {
      color: #fff !important;
      font-weight: 500;
      transition: 0.3s;
    }
    .nav-link:hover {
      color: #b8c6ff !important;
    }

    /* About Section */
    .about-container {
      max-width: 900px;
      margin: 80px auto;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
      text-align: center;
    }

    h1 {
      font-weight: 700;
      margin-bottom: 15px;
    }

    p {
      font-size: 16px;
      line-height: 1.8;
      color: #f0f0f0;
    }

    .btn-custom {
      background-color: #fff;
      color: #1e3c72;
      font-weight: 600;
      border: none;
      padding: 10px 25px;
      border-radius: 10px;
      transition: 0.3s;
      margin-top: 20px;
    }

    .btn-custom:hover {
      background-color: #2a5298;
      color: white;
    }

    footer {
      text-align: center;
      padding: 20px;
      background: rgba(255, 255, 255, 0.1);
      color: #ccc;
      font-size: 14px;
      border-top: 1px solid rgba(255, 255, 255, 0.2);
      margin-top: 40px;
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand" href="index.php">🎓 Smart University</a>
      <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- About Section -->
  <div class="about-container">
    <h1>About Smart University Portal</h1>
    <p>
      The <strong>Smart University Registration Portal</strong> is a comprehensive online system
      designed to digitalize the process of student registration and academic management.
      It allows students to register for courses and exams from anywhere, anytime — reducing
      paperwork and saving time.
    </p>

    <p>
      Admins can manage departments, students, courses, and exam schedules efficiently
      through the centralized dashboard. With a focus on simplicity and user experience,
      the portal aims to bring transparency and automation to university administration.
    </p>

    <p>
      Developed by <strong>Amir Ali</strong> and team as part of the Web Engineering Project, 
      this system leverages modern web technologies (PHP, MySQL, HTML, CSS, and Bootstrap) 
      to ensure scalability, accessibility, and performance.
    </p>

    <a href="index.php" class="btn btn-custom">← Back to Home</a>
  </div>

  <!-- Footer -->
  <footer>
    © <?php echo date('Y'); ?> Smart University Portal | Designed by Amir Ali
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
