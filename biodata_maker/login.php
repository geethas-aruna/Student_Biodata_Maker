
<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, name, password FROM users WHERE email = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];

        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Login</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <p>Email</p>
        <input type="email" name="email"
        placeholder="Enter your email" required>

        <p>Password</p>
        <input type="password" name="password"
        placeholder="Enter password" required>

        <br><br>

        <button type="submit" class="btn">
            Login
        </button>

    </form>

    <p>Don't have an account?</p>
    <a href="register.php">Register Here</a>

</div>

</body>
</html>
