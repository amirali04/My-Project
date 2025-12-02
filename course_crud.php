<?php
include 'db.php';

// ADD Course
if (isset($_POST['add_course'])) {
    $name = $_POST['name'];
    $code = $_POST['code'];
    $dept = $_POST['department'];
    $sem = $_POST['semester'];

    $sql = "INSERT INTO courses (course_name, course_code, department, semester)
            VALUES ('$name', '$code', '$dept', '$sem')";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php?msg=added");
    } else {
        echo "Error: " . $conn->error;
    }
}

// UPDATE Course
if (isset($_POST['update_course'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $code = $_POST['code'];
    $dept = $_POST['department'];
    $sem = $_POST['semester'];

    $sql = "UPDATE courses 
            SET course_name='$name', course_code='$code', department='$dept', semester='$sem' 
            WHERE course_id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php?msg=updated");
    } else {
        echo "Error: " . $conn->error;
    }
}

// DELETE Course
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM courses WHERE course_id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php?msg=deleted");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
