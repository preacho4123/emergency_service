<?php

session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['Full Name'];
    $email = $_POST['Email Address'];
    $mobile_number = $_POST['Mobile Number'];
    $date_of_birth = $_POST['Date of Birth'];
    $blood_group = $_POST['Blood Group'];
    $password = $_POST['Password'];
    $confirm_password = $_POST['Confirm Password'];

    // Check if passwords match
    if ($password != $confirm_password) {
        die("Passwords do not match.");
    }

    // Hash password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert data into database
    $sql = "INSERT INTO users (name, email, mobile_number, date_of_birth, blood_group, password, confirm_password)
            VALUES ('$name', '$email', '$mobile_number', '$date_of_birth', '$blood_group', '$hashed_password', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
        header("Location: login.html");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>