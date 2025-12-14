<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<!-- link gor google font or icon -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_forward" />
<!-- link for swiperjs css -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link rel="stylesheet" href="roots.html">
<title>Rail Ease - Responsive Navbar</title>
<link rel="stylesheet" href="styles.css" />   
</head>
<body>
<!-- navbar -->
<nav class="navbar" role="navigation" aria-label="Main Navigation">
  <div class="logo" tabindex="0">Rail Ease</div>

  <ul class="nav-links" id="nav-links">
    <li><a href="#home" class="nav-link active">Home</a></li>
    <li><a href="select.php" class="nav-link">PNR Status</a></li>
    <li><a href="info2.php" class="nav-link">Information Hub</a></li>
    <li><a href="delete.php" class="nav-link">Delete Ticket</a></li>
    <li><a href="#about-us" class="nav-link">About Us</a></li>
    <li><a href="#contact-us" class="nav-link">Contact Us</a></li>
    <li><a href="signin.php" class="sign-in-btn">Sign In</a></li> 
  </ul>

  <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false" type="button">
    <div></div>
    <div></div>
    <div></div>
  </button>
</nav>

<main id="main-content">
  <!-- ticket booking -->
  <section id="home" tabindex="0">
    <!-- <div class="home-content">
      <img src="C:\Users\Shreeji\Desktop\sem-5\train.jpge.jpeg" alt="Train" class="train-image" />
      <div class="booking-form"> -->
        <!-- <h2>Book Your Ticket</h2>
        id="ticket-booking-form" autocomplete="off" novalidate
        <form  id="bookingForm" aria-label="Ticket Booking Form">
          <input type="text" id="from" name="from" placeholder="From" required />
          <input type="text" id="to" name="to" placeholder="To" required />
          <input type="date" id="date" name="date" required />
          <button type="submit" class="book-btn" aria-label="Book Ticket">Book</button>
        </form> -->
      <!-- </div>
    </div> -->
    <div class="wrapper">
      <div class="imagetrain">
        <img src="tt.jpeg" alt="coudn't load">
        <div class="content">
          <h1>BOOK YOUR JOURNY</h1>
            <a href="booking_dynamic.php"><button>Book Train</button></a>
        </div>
      </div>
    </div>
     
  </section>
  </form>

   <section id="ticket-booking" tabindex="0" class="favourites">
    <div class="favourites-div">
    <h1 class="visiting">Visiting Favourites</h1><br>
    <p class="visiting1">Visiting new places can be an exhilarating experience, offering a chance to explore diverse 
      cultures, cuisines, and landscapes. 
      Whether wandering through the historic streets of a quaint town, hiking in the breathtaking mountains, or relaxing on a sun-kissed beach, each destination has its unique charm. 
      The vibrant markets filled with local crafts, the tantalizing aromas of street food, and the warm smiles of the locals create unforgettable memories. 
      Traveling not only broadens our horizons but also deepens our appreciation for the beauty and diversity of our world.</p>
    </div>
   </section>

     <section class="popular-routes" aria-label="Popular routes">
      <h2>Popular Routes</h2>
      <div class="routes-grid">
        <article tabindex="0" class="route-card" aria-label="Route from New York to Washington D.C.">
          <img class="route-image" src="somnath.jpeg" alt="Train traveling route from New York to Washington D.C. with scenic background" />
          <div class="route-info">
            <h3>Somnath</h3>
            <p>this is the somnath mandir the most popular one.</p>
          </div>
        </article>
        <article tabindex="0" class="route-card" aria-label="Route from San Francisco to Los Angeles">
          <img class="route-image" src="dwarka.jpeg" alt="Train traveling route from San Francisco to Los Angeles along the coast" />
          <div class="route-info">
            <h3>dwarka</h3>
            <p>this is the dwarka mandir.it is know for the dwarika nagari.</p>
          </div>
        </article>
        <article tabindex="0" class="route-card" aria-label="Route from Chicago to Detroit">
          <img class="route-image" src="palitana.jpeg" alt="Train traveling route from Chicago to Detroit through midwestern landscape" />
          <div class="route-info">
            <h3>palitana</h3>
            <p>this is the palitana mandir.there has the most jain mandir.</p>
          </div>
        </article>
         <article tabindex="0" class="route-card" aria-label="Route from Chicago to Detroit">
          <img class="route-image" src="champaner.jpeg" alt="Train traveling route from Chicago to Detroit through midwestern landscape" />
          <div class="route-info">
            <h3>champaner</h3>
            <p>this is he champaner mandir.which is very famous.</p>
          </div>
        </article>
        <article tabindex="0" class="route-card" aria-label="Route from Chicago to Detroit">
          <img class="route-image" src="bhadreshwar.jpeg" alt="Train traveling route from Chicago to Detroit through midwestern landscape" />
          <div class="route-info">
            <h3>bhadreshwar</h3>
            <p>this is the bhadreshwar mandir.a very famous for the tourisom.</p>
          </div>
        </article>
        <article tabindex="0" class="route-card" aria-label="Route from Chicago to Detroit">
          <img class="route-image" src="ambaji.jpeg" alt="Train traveling route from Chicago to Detroit through midwestern landscape" />
          <div class="route-info">
            <h3>champaner</h3>
            <p>the champaner mandir is the most popular for the hindu people.</p>
          </div>
        </article>
      </div>
    </section>

    <br><br><br><br>
    <!-- feedback -->
     <!-- <h2 class="h2-container">Feedback</h2> -->
     <div class="feedback">
     <div class="feedback-container">
      <form action="https://api.web3forms.com/submit" method="POST" class="contact-left">
        <div class="contact-left-title">
          <h2>Give Your Feedback</h2>
          <hr>
        </div>
          <input type="hidden" name="access_key" value="0d6bb8af-0df0-4336-b39f-0f85365443cc">
          <input type="text" name="uname" placeholder="Your Name" class="contact-inputs" required>
          <input type="email" name="email" placeholder="Your Email" class="contact-inputs" required>
          <textarea name="umessage" placeholder="Your Message" class="contact-inputs" required></textarea>
          <button type="submit" class="clssub" name="submitfdb">Submit</button>
      </form>
      <div class="contact-right">
        <img src="train6.jpeg" alt="not found">
      </div>
     </div>
     </div>
    </section>
    <br><br><br><br>
  <section id="about-us" tabindex="0">
    <h2 class="about-us">About Us</h2>
    <p class="about">When it comes to railway travel, making reservations and booking tickets is a crucial step for a smooth journey. 
      Passengers can easily secure their seats through online platforms or at railway stations.
       It's important to check the train schedules and availability to ensure a hassle-free experience. 
       Additionally, safety during travel should always be a priority. 
       Passengers are encouraged to keep their belongings secure, stay aware of their surroundings, and follow any safety guidelines provided by the railway authorities.
        By planning ahead and staying vigilant, travelers can enjoy a comfortable and safe journey.</p>
  </section>

<div class="container">
  <!-- Left Side -->
  <div class="contact-info">
    <h2>RailEase</h2>
    <p><strong>Head Office:</strong><br>Station Road<br>Surat Gujrat- 395003</p>
    <p><strong>Helpline Numbers:</strong><br>Railway Inquiry: 139<br>Emergency Helpline: 182</p>
    <p><strong>Email:</strong> railease5@gmail.com</p>
    <p><strong>Working Hours:</strong><br>Mon - Sat: 9:00 AM - 6:00 PM</p>
  </div>

  <!-- Right Side (Rating Section) -->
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

<footer>
  &copy; 2025 Rail Ease. All rights reserved.
</footer>
</main>
<script>
const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("nav-links");

hamburger.addEventListener("click", () => {
  navLinks.classList.toggle("open");
  hamburger.classList.toggle("active");
});
</script>

<script src="script.js"></script>

</body>
</html>
