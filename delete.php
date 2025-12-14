<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "railway";

// DB connection
$con = new mysqli($server, $username, $password, $dbname);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$msg = ""; // Message placeholder
$msgClass = ""; // Message style class

if (isset($_POST['search'])) {
    $pnr = $_POST['pnr'];

    $sql = "SELECT 
                b.pnr, b.from_station, b.to_station, b.journey_date, b.created_at,
                p.passenger_id, p.name AS passenger_name, p.age, p.aadhaar
            FROM bookings b
            JOIN passengers p ON b.booking_id = p.booking_id
            WHERE b.pnr = ?";
    
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $pnr);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $msg = "No record found for PNR: $pnr";
        $msgClass = "error";
    }
}

if (isset($_POST['delete'])) {
    $pnr = $_POST['pnr'];

    $sql = "DELETE FROM bookings WHERE pnr = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $pnr);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $msg = "Booking with PNR $pnr has been deleted successfully.";
        $msgClass = "success";
    } else {
        $msg = "No booking found for PNR: $pnr";
        $msgClass = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PNR Search & Delete</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f0f4f9; 
            margin: 0; 
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        h2 { text-align: center; color: #333; margin-top: 20px; }
        form { text-align: center; margin-bottom: 15px; }
        input[type="text"] {
            padding: 8px; width: 250px; border: 1px solid #ccc; border-radius: 5px;
        }
        input[type="submit"] {
            padding: 8px 15px; border: none; background: #007BFF; color: white;
            border-radius: 5px; cursor: pointer; margin: 5px;
        }
        input[type="submit"]:hover { background: #0056b3; }
        .msg { text-align: center; font-weight: bold; margin: 10px 0; }
        .success { color: green; }
        .error { color: red; }
        table {
            margin: 20px auto; border-collapse: collapse; width: 100%; max-width: 900px; background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #007BFF; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }

        /* Contact + Rating */
        .container {
          display: flex;
          gap: 20px;
          flex-wrap: wrap;
          justify-content: center;
          margin: 40px auto;
          max-width: 1000px;
        }
        .contact-info, .rating-section {
          flex: 1;
          min-width: 450px;
          background: #ffffff;
          padding: 20px;
          border-radius: 10px;
          box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }
        .contact-info { color: #004d99; }
        .contact-info h2 { margin-bottom: 15px; }
        .rating-section { text-align: center; }
        .rating-section h2 { color: #004aad; margin-bottom: 15px; }
        .stars {
          display: flex;
          justify-content: center;
          gap: 10px;
          margin-bottom: 15px;
        }
        .stars span {
          font-size: 2.5rem;
          color: #ddd;
          cursor: pointer;
          transition: color 0.3s, transform 0.2s;
        }
        .stars span:hover,
        .stars span.hovered { color: #ffcc00; transform: scale(1.2); }
        .stars span.selected { color: #ffcc00; }
        .rating-message {
          font-size: 1rem;
          color: #004aad;
          font-weight: 500;
          margin-top: 10px;
        }

        /* Footer */
        footer {
            background: #004d99;
            color:#fff;
            padding: 16px 32px;
            font-size: 0.9rem;
            text-align: center;
            margin-top: auto;
        }
    </style>
</head>
<body>

<main>
    <h2>Search or Delete Booking by PNR</h2>

    <!-- Search/Delete Form -->
    <form method="POST">
        <input type="text" name="pnr" placeholder="Enter PNR Number" required>
        <input type="submit" name="delete" value="Delete">
    </form>

    <!-- Message display right below search box -->
    <?php if ($msg): ?>
        <p class="msg <?= $msgClass ?>"><?= $msg ?></p>
    <?php endif; ?>

    <!-- Display booking records if search found -->
    <?php
    if (isset($_POST['search']) && isset($result) && $result->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>PNR</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Journey Date</th>
                    <th>Passenger Name</th>
                    <th>Age</th>
                    <th>Aadhaar</th>
                </tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['pnr']."</td>
                    <td>".$row['from_station']."</td>
                    <td>".$row['to_station']."</td>
                    <td>".$row['journey_date']."</td>
                    <td>".$row['passenger_name']."</td>
                    <td>".$row['age']."</td>
                    <td>".$row['aadhaar']."</td>
                  </tr>";
        }
        echo "</table>";
    }
    ?>
    <!-- Contact + Rating -->
    <div class="container">
      <div class="contact-info">
        <h2>RailEase</h2>
        <p><strong>Head Office:</strong><br>Station Road<br>Surat, Gujarat - 395003</p>
        <p><strong>Helpline Numbers:</strong><br>Railway Inquiry: 139<br>Emergency Helpline: 182</p>
        <p><strong>Email:</strong> railease5@gmail.com</p>
        <p><strong>Working Hours:</strong><br>Mon - Sat: 9:00 AM - 6:00 PM</p>
      </div>

      <div class="rating-section">
        <h2>Rate Our Services</h2>
        <div class="stars">
          <span data-rating="1">&#9733;</span>
          <span data-rating="2">&#9733;</span>
          <span data-rating="3">&#9733;</span>
          <span data-rating="4">&#9733;</span>
          <span data-rating="5">&#9733;</span>
        </div>
        <p class="rating-message"></p>
      </div>
    </div>
</main>
<!-- Footer -->
<footer>
  &copy; 2025 RailEase. All rights reserved.
</footer>

<script>
const stars = document.querySelectorAll(".stars span");
const ratingMessage = document.querySelector(".rating-message");

stars.forEach(star => {
  star.addEventListener("mouseover", () => {
    stars.forEach(s => s.classList.remove("hovered"));
    for (let i = 0; i < star.dataset.rating; i++) {
      stars[i].classList.add("hovered");
    }
  });

  star.addEventListener("mouseout", () => {
    stars.forEach(s => s.classList.remove("hovered"));
  });

  star.addEventListener("click", () => {
    stars.forEach(s => s.classList.remove("selected"));
    for (let i = 0; i < star.dataset.rating; i++) {
      stars[i].classList.add("selected");
    }
    ratingMessage.textContent = "Thank you for rating!";
  });
});
</script>

</body>
</html>
