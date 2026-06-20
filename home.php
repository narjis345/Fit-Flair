<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fit & Flair - Home</title>
  <link rel="stylesheet" href="home.css">
</head>

<body> <!-- Header -->
<header class="header">
    <div class="hamburger" id="hamburger">&#9776;</div>
        <div id="d1">FIT & FLAIR</div>
        <nav id="d2" class="nav-links">
            <ul>
                <li class="nav1"><a href="home.php">HOME</a></li>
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
   <!-- Hero Section -->
  <section class="hero">
    <div class="hero-text">
      <h1>"Elegance in Every Thread. <br> Legacy in Every Look."</h1>
      <p>
        Inspired by elegance, driven by detail. Our brand is dedicated to crafting timeless pieces
        that embody sophistication and grace. Every thread is a testament to quality, every design
        a reflection of our passion for excellence.
      </p>
      <a href="category.php"><button class="btn3">SHOP NOW</button></a>
    </div>
    <img src="./images/LAW_TEE-6706_1_vd8l1x.webp" alt="Hero Image">
  </section> <!-- Best Selling Section -->
  <h2 class="section-title">Best Selling</h2>
  <p class="section-subtitle">Bestselling treasures you won’t want to miss</p>
  <div class="product-grid">
    <div class="card">
      <img src="./images/NAYI068-Black-01.webp" alt="Blazer 1">
      <h4>Blazer</h4>
      <p>Rs 10,000 | ⭐ 5.0</p>
<a href="shopnow.php"><button class="btn4">Shop Now</button></a>
    </div>
    <div class="card">
      <img src="./images/5DWT735-GRN_1.webp" alt="Blazer 2">
      <h4>Blazer</h4>
      <p>Rs 10,000 | ⭐ 5.0</p>
      <a href="shopnow.php"><button class="btn4">Shop Now</button></a>
    </div>
    
    <div class="card">
      <img src="./images/NAYI028-White-01.webp" alt="Blazer 4">
      <h4>Blazer</h4>
      <p>Rs 10,000 | ⭐ 5.0</p>
      <a href="shopnow.php"><button class="btn4">Shop Now</button></a>
    </div>
  </div> <!-- Categories Section -->
  <h2 class="section-title">Shop by Category</h2>
  <p class="section-subtitle">Explore our top categories</p>

  <div class="category-grid">
    <div class="card">
      <img src="./images/pexels-royalanwar-450212 (1).jpg" alt="Men" class="mimg">
      <h4>Men</h4>
    </div>
    <div class="card">
      <img src="./images/pexels-moose-photos-170195-1036623 (1).jpg" alt="Women" class="mimg">
      <h4>Women</h4>
    </div>
  </div>
  <div id="col-btn"><a href="category.php"><button class="btn5">Go To Category</button></a></div>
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