// Hamburger menu toggle
const mainContent = document.getElementById('main-content');
const signInPage = document.getElementById('sign-in-page');
const signInBtn = document.getElementById('sign-in-btn');
const backBtn = document.getElementById('back-btn');

// Show sign-in page
signInBtn.addEventListener('click', () => {
  mainContent.style.display = 'none';
  signInPage.classList.add('active');

  // Remove active classes from menu links
  navItems.forEach(nav => nav.classList.remove('active'));
});

// Back button returns to main content
backBtn.addEventListener('click', () => {
  signInPage.classList.remove('active');
  mainContent.style.display = '';

  // Set "Home" as active
  navItems.forEach(nav => nav.classList.remove('active'));
  const homeLink = document.querySelector('a[href="#home"]');
  if(homeLink) homeLink.classList.add('active');
});

// Handle sign-in form submission (simple demo)
const signInForm = document.getElementById('sign-in-form');
signInForm.addEventListener('submit', e => {
  e.preventDefault();
  const username = signInForm.username.value.trim();
  const password = signInForm.password.value.trim();

  if (!username || !password) {
    alert('Please enter username and password.');
    return;
  }

  alert(`Welcome, ${username}! You have signed in.`);
  signInForm.reset();
  backBtn.click(); // Return to main content
});

//ticket booking
// Ticket booking form validation
  
  //date validation
  document.addEventListener('DOMContentLoaded', () => {
  const ticketBookingForm = document.getElementById('ticket-booking-form');
  const dateInput = ticketBookingForm.date;

  const today = new Date();
  const yyyy = today.getFullYear();
  const mm = String(today.getMonth() + 1).padStart(2, '0');
  const dd = String(today.getDate()).padStart(2, '0');
  const minDateStr = yyyy + '-' + mm + '-' + dd;

  // Calculate max date = one month from today
  const maxDate = new Date(today);
  maxDate.setMonth(maxDate.getMonth() + 1);
  // Handle edge case to set the last day of max month if day overflow
  if (maxDate.getDate() !== today.getDate()) {
    maxDate.setDate(0);
  }
  const maxYyyy = maxDate.getFullYear();
  const maxMm = String(maxDate.getMonth() + 1).padStart(2, '0');
  const maxDd = String(maxDate.getDate()).padStart(2, '0');
  const maxDateStr = maxYyyy + '-' + maxMm + '-' + maxDd;

  // Set min and max on date input
  dateInput.setAttribute('min', minDateStr);
  dateInput.setAttribute('max', maxDateStr);

  ticketBookingForm.addEventListener('submit', e => {
    e.preventDefault();

    const from = ticketBookingForm.from.value.trim();
    const to = ticketBookingForm.to.value.trim();
    const dateVal = ticketBookingForm.date.value;

    if (!from || !to || !dateVal) {
      alert('Please fill in all fields.');
      return;
    }

    // Validate date is within the allowed range
    const selectedDate = new Date(dateVal);
    if (selectedDate < today || selectedDate > maxDate) {
      alert('Please select a date within the next month.');
      return;
    }

    alert(`Ticket booked from ${from} to ${to} on ${selectedDate.toDateString()}.`);
    ticketBookingForm.reset();
  });
});