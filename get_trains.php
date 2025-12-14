<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "railway";

$con = new mysqli($server, $username, $password, $dbname);

if ($con->connect_error) {
    die(json_encode(["error" => "Database connection failed"]));
}

$from = strtolower($_GET['from']);
$to = strtolower($_GET['to']);

$sql = "SELECT * FROM trains WHERE LOWER(from_city)='$from' AND LOWER(to_city)='$to'";
$result = $con->query($sql);

$trains = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $trains[] = $row;
    }
}

echo json_encode($trains);
?>
