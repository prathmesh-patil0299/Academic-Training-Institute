<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_email = $_POST['email'];
    $total_fee = $_POST['total_fee'];
    $paid_fee = $_POST['paid_fee'];
    $payment_date = $_POST['payment_date'];
    $remaining_fee = $total_fee - $paid_fee;

    $stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
    $stmt->bind_param("s", $student_email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($student_id);
        $stmt->fetch();
        $stmt->close();

        $stmt = $conn->prepare("INSERT INTO fees (student_id, total_fee, paid_fee, remaining_fee, payment_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iddds", $student_id, $total_fee, $paid_fee, $remaining_fee, $payment_date);

       if ($stmt->execute()) {
            header("Location: Home.html"); // Redirect to your home page
            exit();
        } else {
            echo "<h3 style='color: red;'>Error inserting fee: " . $stmt->error . "</h3>";
}

        $stmt->close();
    } else {
        $message = "<h3 class='error'>Student with this email not found.</h3>";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Fees | Coding Classes</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #3AAFA9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 100%;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        label {
            font-weight: 600;
            color: #555;
        }

        input[type="email"],
        input[type="number"],
        input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #4b79a1;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #283e51;
        }

        .success {
            color: green;
            text-align: center;
            margin-bottom: 15px;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Student Fee Submission</h2>
    <?php if (!empty($message)) echo $message; ?>
    <form method="POST" action="">
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Total Fee:</label>
        <input type="number" name="total_fee" step="0.01" required>

        <label>Paid Fee:</label>
        <input type="number" name="paid_fee" step="0.01" required>

        <label>Payment Date:</label>
        <input type="date" name="payment_date" required>

        <button type="submit">Submit Fee</button>
    </form>
</div>

</body>
</html>