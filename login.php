<?php
session_start();
require 'db.php';

// Only attempt login when the form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Safe-read POST values (no warnings if missing)
    $email    = $_POST['email']    ?? '';
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        echo "<p style='color:red; text-align:center;'>Please enter both email and password.</p>";
    } else {
        // prepare & execute lookup
        $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                // store email in session and redirect to profile
                $_SESSION['email'] = $email;
                header("Location: home.html");
                exit();
            } else {
                echo "<p style='color:red; text-align:center;'>Invalid password.</p>";
            }
        } else {
            echo "<p style='color:red; text-align:center;'>User not found.</p>";
        }

        $stmt->close();
    }

    $conn->close();
} else {
    // If someone just browses to login.php (GET), send them to your form page
    header('Location: login.html');
    exit();
}