<?php
$server = "localhost";
$username = "root";
$password = ""; 
$dbname = "railway";  // your database name

// DB connection
$con = new mysqli($server, $username, $password, $dbname);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Generate PNR
$pnr = "PR" . rand(100000, 999999);

// Collect form data
$from = $_POST['from_station'];
$to = $_POST['to_station'];
$date = $_POST['journey_date'];

$pnames = $_POST['pname'];
$pages = $_POST['page'];
$paadhars = $_POST['paadhar'];

// Insert into bookings table
$stmt = $con->prepare("INSERT INTO bookings (pnr, from_station, to_station, journey_date) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $pnr, $from, $to, $date);
$stmt->execute();
$booking_id = $stmt->insert_id; 
$stmt->close();

// Insert passengers
$stmt = $con->prepare("INSERT INTO passengers (booking_id, name, age, aadhaar) VALUES (?, ?, ?, ?)");
for ($i = 0; $i < count($pnames); $i++) {
    $stmt->bind_param("isis", $booking_id, $pnames[$i], $pages[$i], $paadhars[$i]);
    $stmt->execute();
}
$stmt->close();
header("Location:usrticket.php?pnr=$pnr");
exit();


// echo "<h2>Booking Successful ✅</h2>";
// echo "<p>Your PNR is: <b>$pnr</b></p>";
?>
