<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Railway Booking Form</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f0f4f9; margin: 0; padding: 20px; }
    h2 { text-align: center; color: #333; }
    .form-container { max-width: 650px; background: #fff; padding: 20px; margin: auto;
      border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .box { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px;
      border-radius: 8px; background: #fafafa; }
    label { display: inline-block; width: 100px; font-weight: bold; margin-bottom: 8px; }
    input { padding: 8px; margin-bottom: 12px; width: calc(100% - 110px);
      border: 1px solid #ccc; border-radius: 5px; }
    .passenger { margin-top: 10px; padding: 12px; border: 1px dashed #999;
      border-radius: 6px; background: #fdfdfd; position: relative; }
    .remove-btn { position: absolute; top: 10px; right: 10px;
      background: #dc3545; color: #fff; border: none; border-radius: 4px;
      padding: 4px 8px; cursor: pointer; font-size: 12px; }
    .remove-btn:hover { background: #a71d2a; }
    button { margin-top: 10px; padding: 10px 16px; background: #007bff;
      color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; }
    button:hover { background: #0056b3; }
    .btn-secondary { background: #28a745; }
    .btn-secondary:hover { background: #1e7e34; }
  </style>
</head>
<body>

  <h2>🚆 Railway Booking Form</h2>

  <div class="form-container">
    <!-- <form id="bookingForm" method="POST" action="save_booking.php"> -->
      <form id="bookingForm" method="POST" action="save_booking.php">

      <div class="box">
        <label>From:</label>
        <input type="text" name="from_station" required><br>
        <label>To:</label>
        <input type="text" name="to_station" required><br>
        <label>Date:</label>
        <input type="date" name="journey_date" required>
      </div>

      <div class="box" id="passengerSection">
        <h3>Passenger Details</h3>
        <div class="passenger">
          <label>Name:</label>
          <input type="text" name="pname[]" required><br>
          <label>Age:</label>
          <input type="number" name="page[]" required><br>
          <label>Aadhaar:</label>
          <input type="text" name="paadhar[]" maxlength="12" pattern="[0-9]{12}" placeholder="12-digit Aadhaar" required>
          <button type="button" class="remove-btn" onclick="removePassenger(this)">Remove</button>
        </div>
      </div>

      <button type="button" class="btn-secondary" onclick="addPassenger()">+ Add Passenger</button><br><br>
      <button type="submit"><a herf="usrticket.html">Booking</a></button>
    </form>
  </div>

  <script>
    function addPassenger() {
      let section = document.getElementById("passengerSection");
      let div = document.createElement("div");
      div.classList.add("passenger");
      div.innerHTML = `
        <label>Name:</label>
        <input type="text" name="pname[]" required><br>
        <label>Age:</label>
        <input type="number" name="page[]" required><br>
        <label>Aadhaar:</label>
        <input type="text" name="paadhar[]" maxlength="12" pattern="[0-9]{12}" placeholder="12-digit Aadhaar" required>
        <button type="button" class="remove-btn" onclick="removePassenger(this)">Remove</button>
      `;
      section.appendChild(div);
    }
    function removePassenger(button) {
      button.parentElement.remove();
    }
  </script>

</body>
</html>
