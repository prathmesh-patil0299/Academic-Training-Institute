<?php
session_start();
require 'db.php';

// Redirect to login if not authenticated
if (empty($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

$user_email = $_SESSION['email'];

// Fetch this student’s details and fee summary
$sql = "
  SELECT 
    s.id,
    s.name,
    s.email,
    s.mobile,
    s.course,
    s.education,
    COALESCE(SUM(f.total_fee),0)     AS total_fee,
    COALESCE(SUM(f.paid_fee),0)      AS paid_fee,
    COALESCE(SUM(f.remaining_fee),0) AS remaining_fee
  FROM students s
  LEFT JOIN fees f ON s.id = f.student_id
  WHERE s.email = ?
  GROUP BY s.id
";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $user_email);
$stmt->execute();
$result = $stmt->get_result();

// If no record, redirect or show error
if ($result->num_rows === 0) {
    echo "<p style='text-align:center; color:red;'>No profile found for “{$user_email}”.</p>";
    exit;
}

$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>My Profile | Coding Classes</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f4f8;
      margin: 0; padding: 20px;
    }
    .wrapper {
      max-width: 600px;
      margin: auto;
    }
    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }
    .card {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    .card h2 {
      margin-top: 0;
      color: #3AAFA9;
    }
    .detail-row {
      display: flex;
      justify-content: space-between;
      padding: 8px 0;
      border-bottom: 1px solid #eee;
    }
    .detail-row:last-child {
      border-bottom: none;
    }
    .label {
      font-weight: 600;
      color: #555;
    }
    .value {
      color: #333;
    }
    .btn-logout {
      display: block;
      margin: 20px auto 0;
      padding: 10px 20px;
      background-color: #4b79a1;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      transition: background-color 0.3s;
      text-align: center;
      width: 120px;
    }
    .btn-logout:hover {
      background-color: #283e51;
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <h1>Welcome, <?= htmlspecialchars($row['name']) ?></h1>
    <div class="card">
      <h2>Your Details</h2>
      <div class="detail-row">
        <div class="label">Email:</div>
        <div class="value"><?= htmlspecialchars($row['email']) ?></div>
      </div>
      <div class="detail-row">
        <div class="label">Mobile:</div>
        <div class="value"><?= htmlspecialchars($row['mobile']) ?></div>
      </div>
      <div class="detail-row">
        <div class="label">Course:</div>
        <div class="value"><?= htmlspecialchars($row['course']) ?></div>
      </div>
      <div class="detail-row">
        <div class="label">Education:</div>
        <div class="value"><?= htmlspecialchars($row['education']) ?></div>
      </div>

      <h2 style="margin-top:20px;">Fee Summary</h2>
      <div class="detail-row">
        <div class="label">Total Fee:</div>
        <div class="value"><?= number_format($row['total_fee'],2) ?></div>
      </div>
      <div class="detail-row">
        <div class="label">Paid Fee:</div>
        <div class="value"><?= number_format($row['paid_fee'],2) ?></div>
      </div>
      <div class="detail-row">
        <div class="label">Remaining:</div>
        <div class="value"><?= number_format($row['remaining_fee'],2) ?></div>
      </div>
    </div>

    <a href="logout.php" class="btn-logout">Logout</a>
    
  </div>
</body>
</html>