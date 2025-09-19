<?php
$conn = new mysqli("localhost", "root", "", "drug_metabolism");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $answer = $_POST["security_answer"];
    $new_pass = $_POST["new_password"];
    $hashed_new_pass = password_hash($new_pass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT security_answer FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($stored_answer_hash);
    if ($stmt->fetch()) {
        if (password_verify($answer, $stored_answer_hash)) {
            $stmt->close();
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
            $stmt->bind_param("ss", $hashed_new_pass, $username);
            if ($stmt->execute()) {
                echo "Password updated! <a href='login.php'>Login</a>";
            } else {
                echo "Update failed.";
            }
        } else {
            echo "Wrong answer.";
        }
    } else {
        echo "User not found.";
    }
    $stmt->close();
}
?>

<h2>Reset Password</h2>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Answer to Security Question: <input type="text" name="security_answer" required><br><br>
    New Password: <input type="password" name="new_password" required><br><br>
    <button type="submit">Reset Password</button>
</form>
