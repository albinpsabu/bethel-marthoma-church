<?php
// reset_user.php
require 'db_connect.php';

// 1. Delete old test user
$conn->query("DELETE FROM users WHERE email='admin@bethel.com'");

// 2. Create correct password hash
$new_pass = password_hash("password123", PASSWORD_DEFAULT);

// 3. Insert new user
$sql = "INSERT INTO users (full_name, email, password) VALUES ('Admin User', 'admin@bethel.com', '$new_pass')";

if ($conn->query($sql) === TRUE) {
    echo "<h1>✅ User Reset Successfully!</h1>";
    echo "<h2>Login is now ready.</h2>";
    echo "<p>Email: admin@bethel.com</p>";
    echo "<p>Password: password123</p>";
    echo "<br><a href='index.html'>Go to Login Page</a>";
} else {
    echo "Error: " . $conn->error;
}
?>