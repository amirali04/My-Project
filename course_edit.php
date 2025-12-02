<?php
include 'db.php';

// Get course ID from URL
$id = intval($_GET['id']);

// Fetch course data
$result = $conn->query("SELECT * FROM courses WHERE course_id=$id");
$course = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Course</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h3 class="text-center mb-4">Edit Course</h3>
  <form action="course_crud.php" method="POST" class="card p-4">
    <input type="hidden" name="id" value="<?= $course['course_id'] ?>">
    
    <div class="mb-3">
      <label>Course Name</label>
      <input type="text" name="name" value="<?= htmlspecialchars($course['course_name']) ?>" class="form-control" required>
    </div>
    
    <div class="mb-3">
      <label>Course Code</label>
      <input type="text" name="code" value="<?= htmlspecialchars($course['course_code']) ?>" class="form-control" required>
    </div>
    
    <div class="mb-3">
      <label>Department</label>
      <input type="text" name="department" value="<?= htmlspecialchars($course['department']) ?>" class="form-control" required>
    </div>
    
    <div class="mb-3">
      <label>Semester</label>
      <input type="text" name="semester" value="<?= htmlspecialchars($course['semester']) ?>" class="form-control" required>
    </div>
    
    <button type="submit" name="update_course" class="btn btn-primary w-100">Update Course</button>
  </form>
</div>
</body>
</html>
