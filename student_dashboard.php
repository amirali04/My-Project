<?php
// student_dashboard.php
session_start();
include('db.php'); // must set $conn = new mysqli(...)

// --- Session & role check ---
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php"); // or login.php
    exit();
}
if ($_SESSION['user_role'] !== 'student') {
    // block admins from student dashboard
    header("Location: auth.php");
    exit();
}

$student_id = (int) $_SESSION['user_id'];
$student_name = htmlspecialchars($_SESSION['user_name'] ?? 'Student', ENT_QUOTES);

// Messages for UI feedback
$flash = '';

// --- Handle POST submissions ---
// 1) Exam registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'exam_register') {
    $semester = trim($_POST['semester'] ?? '');
    $exam_type = trim($_POST['exam_type'] ?? '');
    $course_code = trim($_POST['course_code'] ?? '');

    if ($semester === '' || $exam_type === '' || $course_code === '') {
        $flash = 'Please fill all exam registration fields.';
    } else {
        $stmt = $conn->prepare("INSERT INTO exam_registrations (student_id, semester, exam_type, course_code) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $student_id, $semester, $exam_type, $course_code);
        if ($stmt->execute()) {
            $flash = 'Exam registration submitted successfully.';
        } else {
            $flash = 'Error saving exam registration.';
        }
        $stmt->close();
    }
}

// 2) Semester courses registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'semester_register') {
    $semester = trim($_POST['semester_sem'] ?? '');
    // we will accept multiple course codes (checkboxes) named course_codes[]
    $course_codes = $_POST['course_codes'] ?? [];

    if ($semester === '' || empty($course_codes)) {
        $flash = 'Please select semester and at least one course.';
    } else {
        $stmt = $conn->prepare("INSERT INTO semester_registrations (student_id, semester, course_code, course_name) VALUES (?, ?, ?, ?)");
        foreach ($course_codes as $code) {
            $code = trim($code);
            if ($code === '') continue;
            // Optionally split code and name if 'code|name' was passed
            $course_name = null;
            if (strpos($code, '|') !== false) {
                list($c_code, $c_name) = explode('|', $code, 2);
                $course_code = trim($c_code);
                $course_name = trim($c_name);
            } else {
                $course_code = $code;
                $course_name = null;
            }
            $stmt->bind_param("isss", $student_id, $semester, $course_code, $course_name);
            $stmt->execute();
        }
        $stmt->close();
        $flash = 'Semester course registration(s) submitted.';
    }
}

// 3) Summer course registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'summer_register') {
    $course = trim($_POST['summer_course'] ?? '');
    if ($course === '') {
        $flash = 'Please select a summer course.';
    } else {
        $stmt = $conn->prepare("INSERT INTO summer_registrations (student_id, course_name, status) VALUES (?, ?, 'pending')");
        $stmt->bind_param("is", $student_id, $course);
        if ($stmt->execute()) {
            $flash = 'Summer course registration submitted (pending approval).';
        } else {
            $flash = 'Error saving summer course registration.';
        }
        $stmt->close();
    }
}

// --- Fetch data to display ---
// Student details from DB (fresh fetch)
$student = null;
$stmt = $conn->prepare("SELECT id, name, roll_number, department, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res && $res->num_rows === 1) {
    $student = $res->fetch_assoc();
}
$stmt->close();

// My registrations
$exam_regs = [];
$res = $conn->prepare("SELECT id, semester, exam_type, course_code, created_at FROM exam_registrations WHERE student_id = ? ORDER BY created_at DESC");
$res->bind_param("i", $student_id);
$res->execute();
$result = $res->get_result();
if ($result) {
    while ($row = $result->fetch_assoc()) $exam_regs[] = $row;
}
$res->close();

$sem_regs = [];
$res2 = $conn->prepare("SELECT id, semester, course_code, course_name, created_at FROM semester_registrations WHERE student_id = ? ORDER BY created_at DESC");
$res2->bind_param("i", $student_id);
$res2->execute();
$r2 = $res2->get_result();
if ($r2) {
    while ($row = $r2->fetch_assoc()) $sem_regs[] = $row;
}
$res2->close();

$summer_regs = [];
$res3 = $conn->prepare("SELECT id, course_name, status, created_at FROM summer_registrations WHERE student_id = ? ORDER BY created_at DESC");
$res3->bind_param("i", $student_id);
$res3->execute();
$r3 = $res3->get_result();
if ($r3) {
    while ($row = $r3->fetch_assoc()) $summer_regs[] = $row;
}
$res3->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Student Dashboard | Smart University Portal</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    body { background:#e9f2ff; font-family:'Inter',sans-serif; }
    .sidebar { height:100vh; background:#1e3c72; color:#fff; padding-top:30px; position:fixed; width:240px; border-top-right-radius:15px; border-bottom-right-radius:15px; }
    .sidebar h4 { text-align:center; margin-bottom:30px; font-weight:700; letter-spacing:0.5px; }
    .sidebar a{ display:flex; align-items:center; gap:10px; color:#fff; text-decoration:none; padding:12px 25px; margin:5px 10px; border-radius:8px; transition:all .2s; font-size:15px; font-weight:500;}
    .sidebar a:hover,.sidebar a.active{ background:#2a5298; box-shadow:0 4px 10px rgba(0,0,0,.2); transform:translateX(5px);}
    .main-content{ margin-left:240px; padding:25px;}
    .topbar{ background:white; padding:15px 25px; border-radius:10px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 4px 12px rgba(0,0,0,.08);}
    .tab-content{ background:white; border-radius:10px; padding:30px; box-shadow:0 4px 15px rgba(0,0,0,.05); min-height:450px;}
    .profile-box{ background:#f7f9fc; border-radius:10px; padding:20px; border:1px solid #e0e6f0; }
    .btn-primary{ background:#1e3c72; border:none; } .btn-primary:hover{ background:#2a5298; }
  </style>
</head>
<body>

  <div class="sidebar" role="tablist">
    <h4><i class="fas fa-graduation-cap"></i> Smart Portal</h4>
    <a href="#exam" class="active" data-bs-toggle="tab" role="tab" aria-controls="exam" aria-selected="true" id="exam-tab"><i class="fas fa-file-signature"></i> Exam Registration</a>
    <a href="#semester" data-bs-toggle="tab" role="tab" aria-controls="semester" aria-selected="false" id="semester-tab"><i class="fas fa-book"></i> Semester Courses</a>
    <a href="#summer" data-bs-toggle="tab" role="tab" aria-controls="summer" aria-selected="false" id="summer-tab"><i class="fas fa-sun"></i> Summer Courses</a>
    <a href="#myregs" data-bs-toggle="tab" role="tab" aria-controls="myregs" aria-selected="false" id="myregs-tab"><i class="fas fa-list-alt"></i> My Registrations</a>
    <a href="#profile" data-bs-toggle="tab" role="tab" aria-controls="profile" aria-selected="false" id="profile-tab"><i class="fas fa-user-circle"></i> Profile</a>
  </div>

  <div class="main-content">
    <div class="topbar">
      <h5>Welcome, <b><?php echo htmlspecialchars($student['name'] ?? $student_name, ENT_QUOTES); ?></b></h5>
      <a href="logout.php" class="btn btn-outline-primary btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="tabs mt-4">
      <div class="tab-content" id="myTabContent">
        <!-- Exam Registration -->
        <div class="tab-pane fade show active" id="exam" role="tabpanel" aria-labelledby="exam-tab">
          <h4 class="mb-4 text-primary"><i class="fas fa-file-signature"></i> Exam Registration</h4>

          <?php if ($flash): ?>
            <div class="alert alert-info"><?php echo htmlspecialchars($flash, ENT_QUOTES); ?></div>
          <?php endif; ?>

          <form method="POST" action="">
            <input type="hidden" name="action" value="exam_register">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Select Semester</label>
                <select name="semester" class="form-select rounded-3" required>
                  <option value="">Choose...</option>
                  <option>1st Semester</option>
                  <option>2nd Semester</option>
                  <option>3rd Semester</option>
                  <option>4th Semester</option>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Exam Type</label>
                <select name="exam_type" class="form-select rounded-3" required>
                  <option value="">Select...</option>
                  <option>Mid Term</option>
                  <option>Final Term</option>
                </select>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Course Code</label>
              <input type="text" name="course_code" class="form-control rounded-3" placeholder="e.g., CS-401" required />
            </div>
            <button type="submit" class="btn btn-primary mt-2 rounded-3">Submit Registration</button>
          </form>
        </div>

        <!-- Semester Courses Registration -->
        <div class="tab-pane fade" id="semester" role="tabpanel" aria-labelledby="semester-tab">
          <h4 class="mb-4 text-primary"><i class="fas fa-book"></i> Semester Courses Registration</h4>
          <form method="POST" action="">
            <input type="hidden" name="action" value="semester_register">
            <div class="mb-3">
              <label class="form-label">Select Semester</label>
              <select name="semester_sem" class="form-select rounded-3" required>
                <option value="">Select Semester</option>
                <option>1st Semester</option>
                <option>2nd Semester</option>
                <option>3rd Semester</option>
                <option>4th Semester</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Choose Courses</label>
              <!-- NOTE: values can be 'CS-101|Data Structures' to include name -->
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="course_codes[]" value="CS-101|Data Structures" id="course1">
                <label class="form-check-label" for="course1">Data Structures (CS-101)</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="course_codes[]" value="DB-205|Database Systems" id="course2">
                <label class="form-check-label" for="course2">Database Systems (DB-205)</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="course_codes[]" value="SE-310|Software Engineering" id="course3">
                <label class="form-check-label" for="course3">Software Engineering (SE-310)</label>
              </div>
            </div>
            <button type="submit" class="btn btn-primary mt-2 rounded-3">Register Courses</button>
          </form>
        </div>

        <!-- Summer Short Courses -->
        <div class="tab-pane fade" id="summer" role="tabpanel" aria-labelledby="summer-tab">
          <h4 class="mb-4 text-primary"><i class="fas fa-sun"></i> Summer Short Course Registration</h4>
          <form method="POST" action="">
            <input type="hidden" name="action" value="summer_register">
            <div class="mb-3">
              <label class="form-label">Select Summer Course</label>
              <select name="summer_course" class="form-select rounded-3" required>
                <option value="">Select Course</option>
                <option>Web Development Bootcamp</option>
                <option>AI & Machine Learning</option>
                <option>Cyber Security Essentials</option>
              </select>
            </div>
            <button type="submit" class="btn btn-primary mt-2 rounded-3">Register Course</button>
          </form>
        </div>

        <!-- My Registrations -->
        <div class="tab-pane fade" id="myregs" role="tabpanel" aria-labelledby="myregs-tab">
          <h4 class="mb-4 text-primary"><i class="fas fa-list-alt"></i> My Registrations</h4>

          <h6>Exam Registrations</h6>
          <table class="table table-striped">
            <thead>
              <tr><th>Course</th><th>Semester</th><th>Type</th><th>Date</th></tr>
            </thead>
            <tbody>
              <?php if (empty($exam_regs)): ?>
                <tr><td colspan="4" class="text-center">No exam registrations yet.</td></tr>
              <?php else: foreach ($exam_regs as $er): ?>
                <tr>
                  <td><?php echo htmlspecialchars($er['course_code'], ENT_QUOTES); ?></td>
                  <td><?php echo htmlspecialchars($er['semester'], ENT_QUOTES); ?></td>
                  <td><?php echo htmlspecialchars($er['exam_type'], ENT_QUOTES); ?></td>
                  <td><?php echo htmlspecialchars($er['created_at'], ENT_QUOTES); ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>

          <h6 class="mt-4">Semester Course Registrations</h6>
          <table class="table table-striped">
            <thead>
              <tr><th>Course</th><th>Code</th><th>Semester</th><th>Date</th></tr>
            </thead>
            <tbody>
              <?php if (empty($sem_regs)): ?>
                <tr><td colspan="4" class="text-center">No semester course registrations yet.</td></tr>
              <?php else: foreach ($sem_regs as $sr): ?>
                <tr>
                  <td><?php echo htmlspecialchars($sr['course_name'] ?: '-', ENT_QUOTES); ?></td>
                  <td><?php echo htmlspecialchars($sr['course_code'], ENT_QUOTES); ?></td>
                  <td><?php echo htmlspecialchars($sr['semester'], ENT_QUOTES); ?></td>
                  <td><?php echo htmlspecialchars($sr['created_at'], ENT_QUOTES); ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>

          <h6 class="mt-4">Summer Course Registrations</h6>
          <table class="table table-striped">
            <thead>
              <tr><th>Course</th><th>Status</th><th>Date</th></tr>
            </thead>
            <tbody>
              <?php if (empty($summer_regs)): ?>
                <tr><td colspan="3" class="text-center">No summer course registrations yet.</td></tr>
              <?php else: foreach ($summer_regs as $sm): ?>
                <tr>
                  <td><?php echo htmlspecialchars($sm['course_name'], ENT_QUOTES); ?></td>
                  <td><?php echo htmlspecialchars(ucfirst($sm['status']), ENT_QUOTES); ?></td>
                  <td><?php echo htmlspecialchars($sm['created_at'], ENT_QUOTES); ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Profile -->
        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
          <h4 class="mb-4 text-primary"><i class="fas fa-user-circle"></i> My Profile</h4>
          <div class="profile-box">
            <p class="mb-2"><b><i class="fas fa-user"></i> Name:</b> <?php echo htmlspecialchars($student['name'] ?? '-', ENT_QUOTES); ?></p>
            <p class="mb-2"><b><i class="fas fa-id-card"></i> Roll No:</b> <?php echo htmlspecialchars($student['roll_number'] ?? '-', ENT_QUOTES); ?></p>
            <p class="mb-2"><b><i class="fas fa-building"></i> Department:</b> <?php echo htmlspecialchars($student['department'] ?? '-', ENT_QUOTES); ?></p>
            <p class="mb-0"><b><i class="fas fa-envelope"></i> Email:</b> <?php echo htmlspecialchars($student['email'] ?? '-', ENT_QUOTES); ?></p>
          </div>
        </div>

      </div>
    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
