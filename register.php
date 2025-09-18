<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "accademy";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Sanitize input
$name = htmlspecialchars(trim($_POST['name']));
$email = htmlspecialchars(trim($_POST['email']));
$mobile = htmlspecialchars(trim($_POST['mobile']));
$course = htmlspecialchars(trim($_POST['course']));
$education = htmlspecialchars(trim($_POST['education']));

// Validate email and mobile
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  die("Invalid email format.");
}
if (!preg_match("/^[0-9]{10}$/", $mobile)) {
  die("Invalid mobile number.");
}

// Check seat availability
$courseQuery = $conn->prepare("SELECT seat_limit, seats_filled FROM courses WHERE course_name = ?");
$courseQuery->bind_param("s", $course);
$courseQuery->execute();
$courseResult = $courseQuery->get_result();

if ($courseResult->num_rows === 1) {
  $row = $courseResult->fetch_assoc();
  if ($row['seats_filled'] < $row['seat_limit']) {

    // Register student
    $stmt = $conn->prepare("INSERT INTO students (name, email, mobile, course, education) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $mobile, $course, $education);

    if ($stmt->execute()) {
      // Increment seats_filled
      $updateSeats = $conn->prepare("UPDATE courses SET seats_filled = seats_filled + 1 WHERE course_name = ?");
      $updateSeats->bind_param("s", $course);
      $updateSeats->execute();

      header("Location: Home.html");
      exit();
    } else {
      echo "<h2 style='color:red; text-align:center;'>Registration failed. Try again.</h2>";
    }

    $stmt->close();

  } else {
    echo "<h2 style='color:red; text-align:center;'>Seats are full for $course.</h2>";
  }
} else {
  echo "<h2 style='color:red; text-align:center;'>Course not found.</h2>";
}

$courseQuery->close();
$conn->close();
?>
