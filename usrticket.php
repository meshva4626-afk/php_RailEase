<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "railway";

$con = new mysqli($server, $username, $password, $dbname);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$pnr = $_GET['pnr'] ?? '';

$booking = null;
$passengers = [];

if ($pnr) {
    // Fetch booking
    $stmt = $con->prepare("SELECT * FROM bookings WHERE pnr = ?");
    $stmt->bind_param("s", $pnr);
    $stmt->execute();
    $bookingResult = $stmt->get_result();

    if ($bookingResult && $bookingResult->num_rows > 0) {
        $booking = $bookingResult->fetch_assoc();

        // Fetch passengers
        $booking_id = $booking['booking_id'];
        $stmt2 = $con->prepare("SELECT * FROM passengers WHERE booking_id = ?");
        $stmt2->bind_param("i", $booking_id);
        $stmt2->execute();
        $passengerResult = $stmt2->get_result();

        if ($passengerResult && $passengerResult->num_rows > 0) {
            while ($row = $passengerResult->fetch_assoc()) {
                $passengers[] = $row;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>E-Ticket | Indian Railway</title>
  <style>
    body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef3f8; padding: 40px; }
    .ticket { max-width: 800px; margin: auto; background: #fff; border-radius: 14px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15); overflow: hidden; border: 2px solid #007bff; }
    .header { background: linear-gradient(135deg, #007bff, #004aad); color: #fff; padding: 25px; text-align: center; }
    .header h2 { margin: 0; font-size: 28px; letter-spacing: 1px; }
    .header p { margin: 5px 0 0; font-size: 18px; }
    .details { display: flex; flex-wrap: wrap; padding: 25px; background: #fafafa; }
    .details div { flex: 1 1 45%; margin-bottom: 15px; }
    .label { font-size: 12px; color: #777; text-transform: uppercase; letter-spacing: 0.5px; }
    .value { font-size: 18px; font-weight: bold; color: #222; margin-top: 3px; }
    .passenger-list { padding: 25px; }
    .passenger-list h3 { margin-bottom: 15px; color: #333; border-bottom: 2px solid #007bff; display: inline-block; padding-bottom: 5px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    table th, table td { border: 1px solid #ddd; padding: 12px; text-align: center; font-size: 15px; }
    table th { background: #f1f6fc; color: #333; }
    table td { background: #fff; }
    .footer { background: #f9f9f9; padding: 18px; text-align: center; color: #555; font-size: 15px; border-top: 1px solid #ddd; }
    .download-btn { display: block; margin: 25px auto; padding: 12px 25px;
      background: #28a745; color: #fff; border: none; border-radius: 8px;
      font-size: 16px; cursor: pointer; transition: 0.3s; }
    .download-btn:hover { background: #1e7e34; }
  </style>
</head>
<body>

<?php if ($booking) { ?>
<div class="ticket" id="ticketDiv">
  <div class="header">
    <h2>🚆 Indian Railway E-Ticket</h2>
    <p>PNR: <strong><?php echo htmlspecialchars($booking['pnr']); ?></strong></p>
  </div>

  <div class="details">
    <div><div class="label">From</div><div class="value"><?php echo htmlspecialchars($booking['from_station']); ?></div></div>
    <div><div class="label">To</div><div class="value"><?php echo htmlspecialchars($booking['to_station']); ?></div></div>
    <div><div class="label">Journey Date</div><div class="value"><?php echo htmlspecialchars($booking['journey_date']); ?></div></div>
    <div><div class="label">Coach / Seat</div><div class="value">Will be allotted at chart</div></div>
  </div>

  <div class="passenger-list">
    <h3>Passenger Details</h3>
    <?php if (!empty($passengers)) { ?>
    <table>
      <tr><th>Name</th><th>Age</th><th>Aadhaar</th></tr>
      <?php foreach ($passengers as $p) { ?>
        <tr>
          <td><?php echo htmlspecialchars($p['name']); ?></td>
          <td><?php echo htmlspecialchars($p['age']); ?></td>
          <td><?php echo htmlspecialchars($p['aadhaar']); ?></td>
        </tr>
      <?php } ?>
    </table>
    <?php } else { ?>
      <p style="text-align:center; color:red;">No passengers found for this booking.</p>
    <?php } ?>
  </div>

  <div class="footer">
    Have a safe and happy journey! ✨ <br> — Indian Railways
  </div>
</div>

<button class="download-btn" onclick="generatePDF()">⬇ Download Ticket</button>
<?php } else { ?>
  <p style="text-align:center; font-size:18px; color:red;">❌ Invalid PNR or Ticket Not Found</p>
<?php } ?>

<!-- PDF Generator -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function generatePDF(){
  const element = document.getElementById("ticketDiv");
  html2pdf().from(element).save("ticket_<?php echo $pnr; ?>.pdf");
}
function generatePDF(){
  const element = document.getElementById("ticketDiv");
  const opt = {
    margin:       0.5,
    filename:     "ticket_<?php echo $pnr; ?>.pdf",
    image:        { type: 'jpeg', quality: 1 },
    html2canvas:  { scale: 2, useCORS: true },
    jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
  };
  html2pdf().set(opt).from(element).save();
}

</script>

</body>
</html>
