<?php
require 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = trim($_POST['student_id']);
    $name = trim($_POST['name']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    try {
        $stmt = $pdo->prepare(
            "INSERT INTO students (student_id, name, password)
             VALUES (:student_id, :name, :password)"
        );

        $stmt->execute([
            ':student_id' => $student_id,
            ':name' => $name,
            ':password' => $password
        ]);

        header("Location: login.php");
        exit;

    } catch (PDOException $e) {
        $error = "Student ID already exists!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="register-page">

<form method="POST">
    <h2>Student Registration</h2>

    <?php if ($error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <input type="text" name="student_id" placeholder="Student ID" required>
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Register</button>
    <p>Already registered? <a href="login.php">Login here</a></p>
</form>

</body>
</html>
