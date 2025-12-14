<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Railway Reservation - Ticket Booking</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(#fff);
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      padding: 40px 20px;
    }

    .container {
      max-width: 700px;
      width: 100%;
    }

    header {
      text-align: center;
      margin-bottom: 25px;
    }

    header h1 {
      color:blue;
      font-size: 2.5rem;
      font-weight: 700;
    }

    form {
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
      text-align: center;
    }

    form label {
      display: block;
      text-align: left;
      font-weight: 600;
      margin-bottom: 5px;
      color: #374151;
    }

    form input {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 1rem;
    }

    button {
      background: #4f46e5;
      color: white;
      padding: 12px 24px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 1rem;
      font-weight: 600;
      transition: 0.3s;
    }

    button:hover {
      background: #4338ca;
      transform: translateY(-2px);
    }

    .results {
      background: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
      margin-top: 30px;
    }

    .results h2 {
      margin-bottom: 20px;
      text-align: center;
      color: #4f46e5;
    }

    .route-card {
      background: #f9fafb;
      padding: 20px;
      border-radius: 12px;
      margin-bottom: 15px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.08);
      transition: 0.3s;
    }

    .route-card:hover {
      transform: translateY(-4px);
      background: #eef2ff;
    }

    .route-card h3 {
      color: #1f2937;
      margin-bottom: 10px;
    }

    .route-card p {
      margin: 5px 0;
      color: #374151;
    }

    .route-card button {
      margin-top: 10px;
      width: 100%;
      text-align: center;
    }

    .route-card button a {
      text-decoration: none;
      color: white;
      display: block;
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <h1>🚆 Railway Reservation</h1>
    </header>

    <main>
      <form id="bookingForm">
        <label>From:</label>
        <input type="text" id="fromInput" name="from" placeholder="Enter departure city" required>

        <label>To:</label>
        <input type="text" id="toInput" name="to" placeholder="Enter destination city" required>

        <label>Date:</label>
        <input type="date" id="dateInput" name="date" required>

        <button type="submit">🔍 Search Trains</button>
      </form>

      <section class="results" id="resultsSection" hidden>
        <h2>Available Trains</h2>
        <div id="resultsList"></div>
      </section>
    </main>
  </div>

  <script>
    const bookingForm = document.getElementById('bookingForm');
    const resultsSection = document.getElementById('resultsSection');
    const resultsList = document.getElementById('resultsList');
    const dateInput = document.getElementById('dateInput');

    // Set today's date as minimum
    const today = new Date();
    const todayStr = today.toISOString().split('T')[0];
    dateInput.min = todayStr;

    bookingForm.addEventListener('submit', function(e) {
      e.preventDefault();
      resultsList.innerHTML = "";
      resultsSection.hidden = true;

      const fromCity = bookingForm.from.value.trim();
      const toCity = bookingForm.to.value.trim();
      const dateValue = bookingForm.date.value;

      if (!fromCity || !toCity || !dateValue) {
        alert("Please fill all fields");
        return;
      }

      fetch(`get_trains.php?from=${fromCity}&to=${toCity}`)
        .then(res => res.json())
        .then(data => {
          if (data.length === 0) {
            resultsList.innerHTML = `<p style="color:red;text-align:center;">❌ No routes found for ${fromCity} to ${toCity}</p>`;
          } else {
            data.forEach(train => {
              const card = document.createElement("div");
              card.className = "route-card";
              card.innerHTML = `
                <h3>${train.train_name} (${train.train_number})</h3>
                <p><b>Departure:</b> ${train.departure_time}</p>
                <p><b>Arrival:</b> ${train.arrival_time}</p>
                <p><b>Price:</b> ₹${train.price}</p>
                <button onclick="alert('Booking confirmed for ${train.train_name} (${train.train_number}) on ${dateValue}')">
                  <a href="booking_page_info.php">Book Now</a>
                </button>
              `;
              resultsList.appendChild(card);
            });
          }
          resultsSection.hidden = false;
        });
    });
  </script>
</body>
</html>
