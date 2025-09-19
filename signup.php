<?php
// db connection
$conn = new mysqli("localhost", "root", "", "drug_metabolism");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// form processing
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $question = $_POST["security_question"];
    $answer = password_hash($_POST["security_answer"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, security_question, security_answer) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $email, $password, $question, $answer);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success text-center'>Signup successful! <a href='login.php'>Login here</a></div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LiverMetDB | Signup</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styling -->
    <style>
        body {
            background: linear-gradient(to right, #e6f2ff, #f2f9f1);
        }
        .card {
            border-radius: 16px;
        }
        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 500px;">
        <div class="text-center mb-3">
            <h3 class="mb-3">Create Your LiverMetDB Account</h3>
        </div>

        <?= $message ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username:</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password:</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Security Question:</label>
                <select name="security_question" class="form-select" required>
                    <option value="">--Select a question--</option>
                    <option value="pet">What is your pet's name?</option>
                    <option value="school">What is your school name?</option>
                    <option value="city">In which city were you born?</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Answer:</label>
                <input type="text" name="security_answer" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success w-100">Register</button>
        </form>

        <div class="text-center mt-3">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>
</div>

</body>
</html>
