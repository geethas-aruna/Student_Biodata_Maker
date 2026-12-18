
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Welcome to Easy Bio-data Maker!</h1>

    <h2>
        Hello, <?php echo htmlspecialchars($_SESSION["name"]); ?>
    </h2>

    <p>Your login was successful.</p>

    <a href="biodata.php">Create Bio-data</a>

</div>

</body>
</html>
