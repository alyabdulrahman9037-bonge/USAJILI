<?php
include('conn.php');

$error = "";
$message = "";

if (isset($_POST['send'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "All fields are required";
    } else {
        $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

        if (mysqli_query($conn, $query)) {
            $message = "Data inserted successfully";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>

<body>

<?php
if ($error != "") {
    echo "<p style='color:red;'>$error</p>";
}
if ($message != "") {
    echo "<p style='color:green;'>$message</p>";
}
?>

<form method="post">
    <label>USERNAME</label><br>
    <input type="text" name="username"><br><br>

    <label>PASSWORD</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit" name="send">Send</button>
</form>

</body>
</html>
