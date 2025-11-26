<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prevent SQL Injection
    $email = mysqli_real_escape_string($conn, $email);

    // Check User
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Check Password
        if (password_verify($password, $row['password'])) {
            // SUCCESS: Redirect to Dashboard
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['full_name'];
            
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Wrong Password!'); window.location.href='index.html';</script>";
        }
    } else {
        echo "<script>alert('Email Not Found!'); window.location.href='index.html';</script>";
    }
}
?>