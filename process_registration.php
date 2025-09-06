<?php
// Include database connection
require_once 'db_connection.php';

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input data
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $mobile_number = trim($_POST["mobile_number"]);
    $shipping_address = trim($_POST["shipping_address"]);
    $gender = trim($_POST["gender"]);
    $pincode = trim($_POST["pincode"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);
    
    // Validate password match
    if ($password != $confirm_password) {
        die("Error: Passwords do not match.");
    }
    
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, mobile_number, shipping_address, gender, pincode, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $full_name, $email, $mobile_number, $shipping_address, $gender, $pincode, $hashed_password);
    
    // Execute the statement
    if ($stmt->execute()) {
        // Registration successful
        header("Location: registration_success.html");
        exit();
    } else {
        // Handle errors (like duplicate email)
        if ($conn->errno == 1062) {
            die("Error: Email already exists.");
        } else {
            die("Error: " . $stmt->error);
        }
    }
    
}

// Close connection
$conn->close();
?>