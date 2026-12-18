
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
    <title>My Bio-data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>My Bio-data</h1>

<form action="preview.php" method="POST">

    <p>Full Name</p>
    <input type="text" name="name" required>

    <p>Date of Birth</p>
    <input type="date" name="dob" required>

    <p>Gender</p>
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Female</option>
        <option>Male</option>
        <option>Other</option>
    </select>

    <p>Phone Number</p>
    <input type="tel" name="phone" required>

    <p>Email</p>
    <input type="email" name="email" required>

    <p>Address</p>
    <textarea name="address" required></textarea>

    <p>Education</p>
    <input type="text" name="education" required>

    <p>Hobbies</p>
    <input type="text" name="hobbies">

    <br><br>

    <button type="submit" class="btn">
        Create Bio-data
    </button>

</form>

</div>
</body>
</html>
