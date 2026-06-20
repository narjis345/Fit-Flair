<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fit & Flair - Contact Us</title>
  <link rel="stylesheet" href="contact.css" />
  
</head>

<body>
   <!-- Header -->
  <header class="header">
     <div class="hamburger" id="hamburger">&#9776;</div>
    <div id="d1">FIT & FLAIR</div>
    <nav id="d2" class="nav-links">
      <ul>
        <li><a href="home.php">HOME</a></li>
        <LI><a href="aboutus.php">ABOUT US</a></LI>
        <LI><a href="category.php">CATEGORIES</a></LI>
        <LI class="nav1"><a href="contact.php">CONTACT</a></LI>
      </ul>
</nav>
    <div>
      <button id="btn2">
        <img src="./images/shopping-bag (1).png" alt="cart" id="cart"></button>
    </div>
    <div>
       <a href="login.php"><button type="button" id="btn1">LOGIN</button></a>
    </div>
  </div>
</header>
 <!-- Contact Container -->
  <main class="contact-container">
    <h1>Contact Us</h1>
    <p class="tagline">"We're passionate about fashion and dedicated to providing great service. <br>Contact us with any
      questions or concerns!"</p>

<div class="contact-content">
<div class="form-section">
        <h2>Send Message</h2>
        <form>
          <input type="text" placeholder="Full Name" required /><br>
          <input type="email" placeholder="Email" required /><br>
          <textarea placeholder="Type your Message" rows="4" required></textarea><br>
          <a href="home.php"><button type="submit" class="btn">Send</button></a>
        </form>
    </div>
  <div class="info-section">
    <div class="info-block">
          <img src="./images/maps-and-flags.png" alt="Address Icon" class="i1" />
        <div>
            <h3>Address</h3>
            <p>Flip & Flair 123 Main Street<br>Lahore, Punjab 54000<br>Pakistan</p>
        </div>
    </div>

    <div class="info-block">
          <img src="./images/call.png" alt="Phone Icon" />
          <div>
            <h3>Phone</h3>
            <p>+92 321 1234567</p>
          </div>
    </div>

    <div class="info-block">
          <img src="./images/arroba.png" alt="Email Icon" />
          <div>
            <h3>Email</h3>
            <a href="mailto:info@flip&flair.pk">info@flip&flair.pk</a>
          </div>
        </div>
    </div>
</div>
</main>
 <!-- Footer -->
<footer>
  <div class="footer-content">
    <p>&copy; 2025 Fit & Flair. All rights reserved.</p>
    <div class="footer-links">
      <a href="#">Privacy</a>
      <a href="#">Terms</a>
     <a href="contact.php">Contact</a>
    </div>
  </div>
  </footer>
   <!-- Script for ham menu-->
<script>
  const hamburger = document.getElementById('hamburger');
  const navLinks = document.querySelector('.nav-links');

  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
  });
</script>
</body>

</html>