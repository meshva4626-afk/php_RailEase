<?php
$server = "localhost";
$username = "root";
$dbpassword = "";
$dbname = "railway";

$con = mysqli_connect($server, $username, $dbpassword, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $passwordf = $_POST['passwordf'];

    $query = mysqli_query($con, "INSERT INTO user1(username, passwordf) VALUES('$username', '$passwordf')");

    if ($query) {
        echo "<script>alert('User Added Successfully'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Something went wrong: " . mysqli_error($con) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign In - Rail Ease</title>
  <link rel="stylesheet" href="signin.css">
</head>
<body>
  <div class="signin-container">
    <h2>Sign In</h2>
    <form method="post" action="">
      <input type="text" name="username" placeholder="Username" required />
      <input type="password" name="passwordf" placeholder="Password" required />
      <button type="submit" name="submit">Sign In</button>
      <a href="registration.php">registration here?</a>
    </form>
    <p><a href="index.php">Back to Home</a></p>
  </div>
</body>
</html>
