<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Order Successful - Fit & Flair</title>
 <link rel="stylesheet" href="shopnow.css">
  
</head>
<body>
<header class="header">
    <div class="hamburger" id="hamburger">&#9776;</div>
        <div id="d1">FIT & FLAIR</div>
        <nav id="d2" class="nav-links">
            <ul>
                <li><a href="home.php">HOME</a></li>
                <LI><a href="aboutus.php">ABOUT US</a></LI>
                <LI><a href="category.php">CATEGORIES</a></LI>
                <LI><a href="contact.php">CONTACT</a></LI>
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
  <div class="container">
    <div class="success-box">
      <h1>🎉 Thank You!</h1>
      <p>Your order was placed successfully. We’ll notify you once it’s shipped.</p>
      <a href="category.php"><button class="btn">Continue Shopping</button></a>
    </div>
  </div>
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
    <script>
  const hamburger = document.getElementById('hamburger');
  const navLinks = document.querySelector('.nav-links');

  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
  });
</script>
</body>

</html>