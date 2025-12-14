<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Railway Information Hub</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f4f8;
      color: #333;
    }

    /* ===== HEADER ===== */
    header {
      background: linear-gradient(135deg, #004aad, #007bff);
      color: white;
      text-align: center;
      padding: 50px 20px;
      border-bottom-left-radius: 50px;
      border-bottom-right-radius: 50px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    }

    header h1 {
      margin: 0;
      font-size: 2.8rem;
      letter-spacing: 1px;
    }

    header p {
      margin-top: 10px;
      font-size: 1.3rem;
      opacity: 0.9;
    }

    /* ===== CARD SECTION ===== */
    .container {
      max-width: 1100px;
      margin: 50px auto;
      padding: 0 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .card {
      background: white;
      border-radius: 20px;
      padding: 30px 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
      transition: transform 0.4s, box-shadow 0.4s;
      text-align: center;
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .card i {
      font-size: 45px;
      color: #007bff;
      margin-bottom: 20px;
    }

    .card h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: #004aad;
    }

    .card p {
      font-size: 1rem;
      line-height: 1.7;
      color: #555;
    }

    /* ===== FAQ SECTION ===== */
    .faq-section {
      width: 100%;
      margin: 60px auto;
      padding: 40px 20px;
      background: linear-gradient(120deg, #e0f0ff, #ffffff);
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    }

    .faq-section h2 {
      text-align: center;
      color: #004aad;
      margin-bottom: 40px;
      font-size: 2rem;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .accordion {
      max-width: 1000px;
      margin: auto;
    }

    .accordion-item {
      background: #fdfdfd;
      border-radius: 12px;
      margin-bottom: 15px;
      overflow: hidden;
      border-left: 5px solid #007bff;
      transition: all 0.4s;
    }

    .accordion-item.active {
      border-left-color: #004aad;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }

    .accordion-header {
      padding: 18px 25px;
      cursor: pointer;
      background: #007bff;
      color: white;
      font-size: 1.1rem;
      font-weight: 500;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: background 0.3s;
    }

    .accordion-header:hover {
      background: #004aad;
    }

    .accordion-header i {
      transition: transform 0.4s;
      font-size: 1rem;
      color: #fff;
    }

    .accordion-content {
      max-height: 0;
      overflow: hidden;
      padding: 0 25px;
      background: #f8faff;
      color: #333;
      line-height: 1.7;
      font-size: 0.97rem;
      transition: max-height 0.5s ease, padding 0.4s;
      border-top: 1px solid #e0e0e0;
    }

    .accordion-item.active .accordion-content {
      max-height: 500px;
      padding: 20px 25px;
    }

    .accordion-item.active .accordion-header i {
      transform: rotate(180deg);
    }

    /* ===== FOOTER ===== */
    footer {
      text-align: center;
      background: #004aad;
      color: white;
      padding: 25px 20px;
      margin-top: 60px;
      font-size: 0.95rem;
      letter-spacing: 0.5px;
    }

    /* Responsive adjustments */
    @media(max-width: 600px) {
      .card i {
        font-size: 38px;
      }
      header h1 {
        font-size: 2rem;
      }
    }

  </style>
  <!-- Font Awesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>

  <!-- HEADER -->
  <header>
    <h1>Railway Information Hub</h1>
    <p>Everything you need to know for a safe and smooth journey 🚆</p>
  </header>

  <!-- CARD SECTION -->
  <div class="container">
    <div class="card">
      <i class="fas fa-train"></i>
      <h3>Train Timings</h3>
      <p>Check departure and arrival schedules in real-time to plan your journey better.</p>
    </div>
    <div class="card">
      <i class="fas fa-ticket-alt"></i>
      <h3>PNR Status</h3>
      <p>Track your booking details and seat confirmation updates with your PNR number.</p>
    </div>
    <div class="card">
      <i class="fas fa-shield-alt"></i>
      <h3>Travel Safety</h3>
      <p>Follow safety guidelines, carry valid ID proofs, and stay alert while traveling.</p>
    </div>
    <div class="card">
      <i class="fas fa-info-circle"></i>
      <h3>General Guidelines</h3>
      <p>Learn about baggage rules, cancellation policies, and refund procedures.</p>
    </div>
    <div class="card">
      <i class="fas fa-utensils"></i>
      <h3>Onboard Services</h3>
      <p>Know about catering, bedding, and other facilities available during your journey.</p>
    </div>
    <div class="card">
      <i class="fas fa-phone-alt"></i>
      <h3>Helpline Numbers</h3>
      <p>For emergencies, complaints, or assistance, contact railway helplines anytime.</p>
    </div>
  </div>

  <!-- FAQ SECTION -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <div class="accordion">

      <div class="accordion-item">
        <div class="accordion-header">
          <span>What is a PNR number?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="accordion-content">
          <p>The Passenger Name Record (PNR) is a unique 10-digit number printed on your ticket.  
          It stores journey details, train number, seat/berth status, and booking info.  
          You can check PNR status online to know whether your ticket is confirmed, RAC, or waitlisted.</p>
        </div>
      </div>

      <div class="accordion-item">
        <div class="accordion-header">
          <span>How early should I book my train ticket?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="accordion-content">
          <p>Tickets can be booked up to 120 days in advance for most trains.  
          Tatkal tickets open one day before the journey date.  
          Booking early gives better chances of confirmation.</p>
        </div>
      </div>

      <div class="accordion-item">
        <div class="accordion-header">
          <span>What ID proof is required during travel?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="accordion-content">
          <p>A valid government ID is mandatory.  
          Accepted IDs: Aadhaar, Voter ID, Passport, Driving License, PAN card.  
          Ensure the passenger’s name matches the ID proof.</p>
        </div>
      </div>

      <div class="accordion-item">
        <div class="accordion-header">
          <span>Can I cancel my railway ticket?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="accordion-content">
          <p>Yes, tickets can be canceled online or at the booking counter.  
          Charges depend on class, ticket status, and time of cancellation.  
          Refunds are processed back to the payment method.</p>
        </div>
      </div>

      <div class="accordion-item">
        <div class="accordion-header">
          <span>What facilities are available onboard?</span>
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="accordion-content">
          <p>Facilities differ by train.  
          Common services: catering, sleeper berths, AC coaches, washrooms.  
          Premium trains like Rajdhani & Shatabdi offer meals, Wi-Fi, and more comfort.</p>
        </div>
      </div>

    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    © 2025 Indian Railway | All Rights Reserved
  </footer>

  <script>
    const items = document.querySelectorAll(".accordion-item");
    items.forEach(item => {
      item.querySelector(".accordion-header").addEventListener("click", () => {
        item.classList.toggle("active");
        items.forEach(i => {
          if(i !== item) i.classList.remove("active");
        });
      });
    });
  </script>
</body>
</html>
