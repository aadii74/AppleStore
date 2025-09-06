<?php
session_start();
require_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Validate inputs
    if (empty($email) || empty($password)) {
        die("Please fill in all fields.");
    }

    // Prepare SQL to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, full_name, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Password is correct, start session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            
            // Redirect to dashboard or home page
            header("Location: shop.php");
            exit();
        } else {
            // Invalid password
            die("Invalid email or password.");
        }
    } else {
        // User not found
        die("Invalid email or password.");
    }

    $conn->close();
}
?>





