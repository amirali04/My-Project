
<?php
// Database Connection

$servername = "localhost";
$username = "root";
$password = ""; // leave blank for XAMPP
$dbname = "university_portal";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Database Connection failed: " . $conn->connect_error);
} else {
    // echo "✅ Connected Successfully"; // (optional: for debugging)
}
?>
