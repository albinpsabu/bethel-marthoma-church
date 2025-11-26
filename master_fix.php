<?php
// master_fix.php
// 1. FORCE ERROR REPORTING (This will show us why it was white)
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Step 1: Script Started...</h1>";

// 2. DEFINE DATABASE SETTINGS (Directly here, so we don't need other files)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "church_db";

// 3. CONNECT TO DATABASE
echo "Step 2: Attempting Connection...<br>";
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("<h2 style='color:red'>CRITICAL ERROR: Database Connection Failed! <br>" . $conn->connect_error . "</h2>");
}
echo "<strong>Database Connected Successfully.</strong><br>";

// 4. RESET THE USER
echo "Step 3: Resetting User...<br>";

// Delete old user to prevent duplicates
$conn->query("DELETE FROM users WHERE email='admin@bethel.com'");

// Create new password hash
$new_pass = password_hash("password123", PASSWORD_DEFAULT);

// Insert new user
$sql = "INSERT INTO users (full_name, email, password) VALUES ('Admin User', 'admin@bethel.com', '$new_pass')";

if ($conn->query($sql) === TRUE) {
    echo "<hr>";
    echo "<h1 style='color:green'>✅ REPAIR SUCCESSFUL!</h1>";
    echo "<h3>You can now login.</h3>";
    echo "<ul>";
    echo "<li><strong>Email:</strong> admin@bethel.com</li>";
    echo "<li><strong>Password:</strong> password123</li>";
    echo "</ul>";
    echo "<a href='index.html' style='font-size:20px; font-weight:bold;'>Go to Login Page</a>";
} else {
    echo "<h2 style='color:red'>SQL Error: " . $conn->error . "</h2>";
}

$conn->close();
?>