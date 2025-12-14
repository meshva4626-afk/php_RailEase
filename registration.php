<?php
$server = "localhost";
$username = "root";
$dbpassword = "";
$dbname = "railway";

// Connect to database
$con = mysqli_connect($server, $username, $dbpassword, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $usrmessage = $_POST['usrmessage'];

    // Insert into table
    $sql = "INSERT INTO registration (fullname, email, phone,usrmessage) 
            VALUES ('$fullname', '$email', '$phone', '$usrmessage')";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Registration Successful'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }
}

// Close connection
mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Form</title>
  <link rel="stylesheet" href="register.css">
</head>
<body>
  <div class="form-section">
    <h2>Registration Form</h2>
    <form method="post" action="">
      <label for="name">Full Name</label>
      <input type="text" id="name" name="fullname" placeholder="Enter your name" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="Enter your email" required>

      <label for="phone">Phone</label>
      <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>

      <label for="message">Message</label>
      <textarea id="message" name="usrmessage" placeholder="Enter your message"></textarea>

      <button type="submit" name="register">Register</button>
    </form>
  </div>
</body>
</html>
