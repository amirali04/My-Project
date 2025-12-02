<?php
include("db.php");

// ✅ Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ob_start();

// Database Connection (already included via db.php)
$conn = new mysqli("localhost", "root", "", "university_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'];

    // ================= REGISTER =================
    if ($action === "register") {
        $fullname = trim($_POST['fullname']);
        $rollno = trim($_POST['rollno']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $role = $_POST['role'];

        if (empty($fullname) || empty($email) || empty($password) || empty($role) || empty($rollno)) {
            echo "<script>alert('Please fill all fields.'); window.history.back();</script>";
            exit;
        }

        // Check if email or roll number already exists
        $check = $conn->prepare("SELECT * FROM students WHERE email=? OR rollno=?");
        $check->bind_param("ss", $email, $rollno);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('Email or Roll No already exists!'); window.history.back();</script>";
            exit;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO students (fullname, rollno, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $fullname, $rollno, $email, $hashed, $role);

        if ($stmt->execute()) {
            // Automatic login after registration
            $user_id = $stmt->insert_id;

            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $fullname;
            $_SESSION['user_role'] = $role;
            $_SESSION['user_email'] = $email;

            if ($role === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: student_dashboard.php");
            }
            exit;
        } else {
            echo "<script>alert('Error during registration.'); window.history.back();</script>";
            exit;
        }
    }

    // ================= LOGIN =================
    if ($action === "login") {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        $stmt = $conn->prepare("SELECT * FROM students WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Set session values
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['fullname'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_email'] = $user['email'];

                if ($user['role'] === 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: student_dashboard.php");
                }
                exit;
            } else {
                echo "<script>alert('Incorrect password!'); window.history.back();</script>";
                exit;
            }
        } else {
            echo "<script>alert('User not found!'); window.history.back();</script>";
            exit;
        }
    }
}

ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart University Portal | Auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #e9f2ff;
        }
        .auth-container {
            max-width: 500px;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.08);
            margin: 50px auto;
        }
        .tab-btn {
            width: 50%;
            border: none;
            background: #f1f5ff;
            padding: 10px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
        }
        .tab-btn.active {
            background: #1e3c72;
            color: white;
        }
        .hidden { display: none; }
        .btn-primary {
            background: #1e3c72;
            border: none;
        }
        .btn-primary:hover { background: #2a5298; }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="d-flex mb-4">
        <button id="loginTab" class="tab-btn active" onclick="showForm('login')">Login</button>
        <button id="registerTab" class="tab-btn" onclick="showForm('register')">Register</button>
    </div>

    <!-- LOGIN FORM -->
    <form id="loginForm" method="POST" action="">
        <input type="hidden" name="action" value="login">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <!-- REGISTER FORM -->
    <form id="registerForm" method="POST" action="" class="hidden">
        <input type="hidden" name="action" value="register">
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="fullname" class="form-control" placeholder="Enter your name" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Roll Number</label>
            <input type="text" name="rollno" class="form-control" placeholder="Enter roll number" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Create password" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="">-- Select Role --</option>
                <option value="student">Student</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>
</div>

<script>
function showForm(formType) {
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");
    const loginTab = document.getElementById("loginTab");
    const registerTab = document.getElementById("registerTab");

    if (formType === "login") {
        loginForm.classList.remove("hidden");
        registerForm.classList.add("hidden");
        loginTab.classList.add("active");
        registerTab.classList.remove("active");
    } else {
        loginForm.classList.add("hidden");
        registerForm.classList.remove("hidden");
        registerTab.classList.add("active");
        loginTab.classList.remove("active");
    }
}
</script>

</body>
</html>
