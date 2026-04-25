<?php
include 'db.php';

if(isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (username, password)
            VALUES ('$username', '$password')";

    if($conn->query($sql) === TRUE) {
        echo "Registration Successful! <a href='index.php'>Login here</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register Page</h2>

<form method="post">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>

    <input type="submit" name="register" value="Register">
</form>

<br>
<a href="index.php">Already have account? Login</a>

</body>
</html>