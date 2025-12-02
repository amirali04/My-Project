<?php
session_start();
include 'db.php'; // Database connection

// Admin authentication
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin'){
    header("Location: auth.php?action=login");
    exit;
}

// Handle deletion
if(isset($_GET['delete_student'])){
    $id = intval($_GET['delete_student']);
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit;
}
if(isset($_GET['delete_course'])){
    $id = intval($_GET['delete_course']);
    $conn->query("DELETE FROM courses WHERE course_id=$id");
    header("Location: admin_dashboard.php");
    exit;
}
if(isset($_GET['delete_exam'])){
    $id = intval($_GET['delete_exam']);
    $conn->query("DELETE FROM exams WHERE id=$id"); // fixed column
    header("Location: admin_dashboard.php");
    exit;
}
if(isset($_GET['delete_registration'])){
    $id = intval($_GET['delete_registration']);
    $conn->query("DELETE FROM registrations WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit;
}

// Handle Add Course
if(isset($_POST['add_course'])){
    $code = $_POST['course_code'];
    $name = $_POST['course_name'];
    $credits = $_POST['course_credits'];
    $desc = $_POST['course_description'];
    $conn->query("INSERT INTO courses(course_code, course_name, credits, description) VALUES('$code','$name','$credits','$desc')");
    header("Location: admin_dashboard.php");
    exit;
}

// Handle Add Exam
if(isset($_POST['add_exam'])){
    $course_code = $_POST['exam_course_code'];
    $exam_date = $_POST['exam_date'];
    $room = $_POST['exam_room'];
    $conn->query("INSERT INTO exams(course_code, exam_date, room) VALUES('$course_code','$exam_date','$room')"); // removed exam_time if not exist
    header("Location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
body { background: #f4f6f9; }
.sidebar { width: 220px; position: fixed; height: 100%; background: #1e3c72; color: #fff; padding-top: 20px; }
.sidebar a { color: #fff; text-decoration: none; display: block; padding: 10px 20px; margin-bottom: 5px; border-radius: 6px; }
.sidebar a.active, .sidebar a:hover { background: #2a5298; }
.main-container { margin-left: 230px; padding: 20px; }
.topbar { display: flex; justify-content: space-between; margin-bottom: 20px; }
.table-responsive { margin-top: 15px; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center mb-4">Admin Portal</h4>
    <a href="#students" class="active" onclick="showTab('students')"><i class="fas fa-user-graduate"></i> Manage Students</a>
    <a href="#courses" onclick="showTab('courses')"><i class="fas fa-book-open"></i> Manage Courses</a>
    <a href="#exams" onclick="showTab('exams')"><i class="fas fa-file-alt"></i> Manage Exams</a>
    <a href="#registrations" onclick="showTab('registrations')"><i class="fas fa-list"></i> View Registrations</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Container -->
<div class="main-container">
<div class="topbar">
    <span>Welcome, <b><?php echo $_SESSION['user_name']; ?></b></span>
</div>

<!-- Students Tab -->
<div id="students" class="tab-content">
    <h4>Manage Students</h4>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Name</th><th>Roll No</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
        <tbody>
        <?php
        $res = $conn->query("SELECT * FROM students");
        if($res->num_rows>0){
            while($row = $res->fetch_assoc()){
                echo "<tr>
                        <td>{$row['fullname']}</td>
                        <td>{$row['rollno']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['role']}</td>
                        <td><a href='?delete_student={$row['id']}' class='btn btn-sm btn-outline-danger'><i class='fas fa-trash'></i></a></td>
                    </tr>";
            }
        }else{
            echo "<tr><td colspan='5'>No students found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</div>

<!-- Courses Tab -->
<div id="courses" class="tab-content" style="display:none;">
    <h4>Manage Courses</h4>
    <form method="post" class="mb-3">
        <input type="text" name="course_code" placeholder="Course Code" class="form-control mb-2" required>
        <input type="text" name="course_name" placeholder="Course Name" class="form-control mb-2" required>
        <input type="number" name="course_credits" placeholder="Credits" class="form-control mb-2" required>
        <textarea name="course_description" placeholder="Description" class="form-control mb-2" required></textarea>
        <button type="submit" name="add_course" class="btn btn-primary">Add Course</button>
    </form>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Code</th><th>Name</th><th>Credits</th><th>Description</th><th>Actions</th></tr></thead>
        <tbody>
        <?php
        $res = $conn->query("SELECT * FROM courses");
        if($res->num_rows>0){
            while($row=$res->fetch_assoc()){
                echo "<tr>
                        <td>{$row['course_code']}</td>
                        <td>{$row['course_name']}</td>
                        <td>{$row['credits']}</td>
                        <td>{$row['description']}</td>
                        <td><a href='?delete_course={$row['course_id']}' class='btn btn-sm btn-outline-danger'><i class='fas fa-trash'></i></a></td>
                    </tr>";
            }
        }else{
            echo "<tr><td colspan='5'>No courses found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
    </div>
</div>

<!-- Exams Tab -->
<div id="exams" class="tab-content" style="display:none;">
    <h4>Manage Exams</h4>
    <form method="post" class="mb-3">
        <select name="exam_course_code" class="form-control mb-2" required>
            <option value="">Select Course</option>
            <?php
            $courses = $conn->query("SELECT course_code, course_name FROM courses");
            while($c=$courses->fetch_assoc()){
                echo "<option value='{$c['course_code']}'>{$c['course_name']}</option>";
            }
            ?>
        </select>
        <input type="date" name="exam_date" class="form-control mb-2" required>
        <input type="text" name="exam_room" placeholder="Room" class="form-control mb-2">
        <button type="submit" name="add_exam" class="btn btn-primary">Add Exam</button>
    </form>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Course</th><th>Date</th><th>Room</th><th>Actions</th></tr></thead>
        <tbody>
        <?php
        $res=$conn->query("SELECT e.id, e.course_code, e.exam_date, e.room, c.course_name FROM exams e JOIN courses c ON e.course_code=c.course_code");
        if($res->num_rows>0){
            while($row=$res->fetch_assoc()){
                echo "<tr>
                        <td>{$row['course_name']}</td>
                        <td>{$row['exam_date']}</td>
                        <td>{$row['room']}</td>
                        <td><a href='?delete_exam={$row['id']}' class='btn btn-sm btn-outline-danger'><i class='fas fa-trash'></i></a></td>
                    </tr>";
            }
        }else{
            echo "<tr><td colspan='4'>No exams found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
    </div>
</div>

<!-- Registrations Tab -->
<div id="registrations" class="tab-content" style="display:none;">
    <h4>View Registrations</h4>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Student</th><th>Course Code</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php
        $res=$conn->query("SELECT r.id, s.fullname, r.course_code, r.status FROM registrations r JOIN students s ON r.student_id=s.id");
        if($res->num_rows>0){
            while($row=$res->fetch_assoc()){
                echo "<tr>
                        <td>{$row['fullname']}</td>
                        <td>{$row['course_code']}</td>
                        <td>{$row['status']}</td>
                        <td><a href='?delete_registration={$row['id']}' class='btn btn-sm btn-outline-danger'><i class='fas fa-trash'></i></a></td>
                    </tr>";
            }
        }else{
            echo "<tr><td colspan='4'>No registrations found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
    </div>
</div>

</div> <!-- main-container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showTab(tabId){
    const tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(t => t.style.display='none');
    document.getElementById(tabId).style.display='block';

    // Highlight sidebar
    const links = document.querySelectorAll('.sidebar a');
    links.forEach(l => l.classList.remove('active'));
    document.querySelector('.sidebar a[href="#'+tabId+'"]').classList.add('active');
}
// Show first tab by default
showTab('students');
</script>
</body>
</html>
