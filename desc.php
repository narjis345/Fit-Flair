<?php
$conn = mysqli_connect("localhost", "root", "", "flip_flair");
if (!isset($_GET['id'])) {
  die("Product ID not specified.");
}
$id = (int)$_GET['id']; 
$query = "SELECT * FROM products WHERE product_id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result)>0) {
  $products = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fit & Flair - Description</title>
  <link rel="stylesheet" href="desc.css" />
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
 <!-- Product Details-->
  <h1>Product Details</h1>

  <div class="product-container">
    <div class="main-product">
      <img src="./images/<?php echo $products["image"]; ?>" id="main-img" alt="<?= $products['name']; ?>">
      <div class="thumbnails">
        <img src="./images/<?php echo $products["image"]; ?>" id="img1">
        <img src="./images/<?php echo $products["img2"]; ?>" id="img2"> 
        <img src="./images/<?php echo $products["img3"]; ?>" id="img3">
      </div>
    </div>

    <div class="product-info">
      <h2><?= $products['name']; ?></h2>
      <p class="price">Rs <?= $products['original_price']; ?></p>
    <a href="shopnow.php"><button class="btn">Shop Now</button></a>
      <p class="description">
        <?= $products['description']; ?></p>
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
    let main = document.getElementById("main-img");
    let img1 = document.getElementById("img1");
    let img2 = document.getElementById("img2");
    let img3 = document.getElementById("img3");

    img1.addEventListener("click", function () {
      main.src = "./images/<?php echo $products["image"]; ?>";
      img1.style.opacity = 1;
      img2.style.opacity = 0.7;
      img3.style.opacity = 0.7;
    });

    img2.addEventListener("click", function () {
      main.src = "./images/<?php echo $products["img2"]; ?>";
      img2.style.opacity = 1;
      img1.style.opacity = 0.7;
      img3.style.opacity = 0.7;
    });

    img3.addEventListener("click", function () {
      main.src = "./images/<?php echo $products["img3"]; ?>";
      img3.style.opacity = 1;
      img1.style.opacity = 0.7;
      img2.style.opacity = 0.7;
    });
  const hamburger = document.getElementById('hamburger');
  const navLinks = document.querySelector('.nav-links');

  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
  });

  </script>
</body>
</html>