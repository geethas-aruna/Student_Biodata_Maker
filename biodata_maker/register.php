
<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = password_hash(
        $_POST["password"],
        PASSWORD_DEFAULT
    );

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (name, email, password)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt, "sss", $name, $email, $password
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: login.php");
        exit;
    } else {
        $message = "Email already exists or registration failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Create Account</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <p>Full Name</p>
        <input type="text" name="name"
        placeholder="Enter your name" required>

        <p>Email</p>
        <input type="email" name="email"
        placeholder="Enter your email" required>

        <p>Password</p>
        <input type="password" name="password"
        placeholder="Enter password" required>

        <br><br>

        <button type="submit" class="btn">
            Register
        </button>

    </form>

    <p>Already have an account?</p>
    <a href="login.php">Login Here</a>

</div>

</body>
</html>
