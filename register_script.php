<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. Check if email already exists
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        echo "<script>alert('This email is already registered! Please Login.'); window.location.href='index.html';</script>";
    } else {
        // 2. Encrypt the Password (Security Best Practice)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 3. Insert into Database
        $sql = "INSERT INTO users (full_name, email, password) VALUES ('$name', '$email', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Registration Successful! You can now login.'); window.location.href='index.html';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>
