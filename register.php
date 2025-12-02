<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $name = trim($_POST['name']);
    $roll_number = isset($_POST['roll_number']) ? trim($_POST['roll_number']) : null;
    $department = isset($_POST['department']) ? trim($_POST['department']) : null;
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($role) || empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
        exit();
    }

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
        exit();
    }

    $hashed = md5($password);

    if ($role === "student") {
        if (empty($roll_number) || empty($department)) {
            echo "<script>alert('Please provide roll number and department.'); window.history.back();</script>";
            exit();
        }

        $check = $conn->prepare("SELECT * FROM students WHERE email = ? OR roll_number = ?");
        $check->bind_param("ss", $email, $roll_number);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            echo "<script>alert('Student already exists!'); window.history.back();</script>";
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO students (name, roll_number, department, email, password, role) VALUES (?, ?, ?, ?, ?, 'student')");
        $stmt->bind_param("sssss", $name, $roll_number, $department, $email, $hashed);

    } else {
        $check = $conn->prepare("SELECT * FROM admins WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            echo "<script>alert('Admin already exists!'); window.history.back();</script>";
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO admins (name, email, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->bind_param("sss", $name, $email, $hashed);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful! You can now log in.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Error during registration.'); window.history.back();</script>";
    }
}
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Smart University Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #e9f2ff; }
        .register-container {
            max-width: 600px;
            background: white;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.08);
            margin: 50px auto;
        }
        .form-control, .form-select { height: 48px; border-radius: 8px; }
        .btn-primary {
            height: 48px; border-radius: 8px;
            background: #1e3c72; border: none;
        }
        .btn-primary:hover { background: #2a5298; }
        .role-tabs button {
            width: 50%; border: none; padding: 12px;
            border-radius: 20px; background: #f1f5ff; font-weight: 500;
        }
        .role-tabs button.active { background: #1e3c72; color: white; }
    </style>
</head>
<body>

<div class="register-container">
    <h3 class="text-center mb-2 fw-bold">Register</h3>
    <p class="text-center text-muted mb-4">Create your account to access the Smart University Portal</p>

```
<div class="d-flex role-tabs mb-3">
    <button type="button" id="studentTab" class="active" onclick="switchRole('student')">Student</button>
    <button type="button" id="adminTab" onclick="switchRole('admin')">Admin</button>
</div>

<form action="" method="POST">
    <input type="hidden" name="role" id="role" value="student">

    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
    </div>

    <div id="studentFields">
        <div class="mb-3">
            <label class="form-label">Roll Number</label>
            <input type="text" name="roll_number" class="form-control" placeholder="Enter roll number">
        </div>
        <div class="mb-3">
            <label class="form-label">Department</label>
            <select name="department" class="form-select">
                <option value="">Select your department</option>
                <option>Computer Systems Engineering</option>
                <option>Software Engineering</option>
                <option>Information Technology</option>
                <option>Cyber Security</option>
                <option>Electrical Engineering</option>
            </select>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="Enter email" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Create password" required>
    </div>
    <div class="mb-4">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Register</button>
</form>

<p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p>
```

</div>

<script>
function switchRole(role) {
    document.getElementById('role').value = role;
    document.getElementById('studentFields').style.display = (role === 'student') ? 'block' : 'none';
    document.getElementById('studentTab').classList.toggle('active', role === 'student');
    document.getElementById('adminTab').classList.toggle('active', role === 'admin');
}
</script>

</body>
</html>
