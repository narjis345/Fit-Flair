<?php
$con = mysqli_connect("localhost","root","","flip_flair");
$query = "select * from products";
$qury = "select * from women";
$result =  mysqli_query($con,$query);
$result1 =  mysqli_query($con,$qury);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fit & Flair - Collections</title>
 <link rel="stylesheet" href="category.css" />
</head>

<body>
  <!-- Header -->
 <header class="header">
   <div class="hamburger" id="hamburger">&#9776;</div>
        <div id="d1">FIT & FLAIR</div>
        <nav id="d2"class="nav-links">
            <ul>
                <li><a href="home.php">HOME</a></li>
        <LI><a href="aboutus.php">ABOUT US</a></LI>
        <LI class="nav1"><a href="category.php">CATEGORIES</a></LI>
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

  <!-- Men's Collection -->
  <h2 class="section-title">Men's Collection</h2>
  <p class="section-subtitle">Explore our best styles for men</p>
  <div class="product-grid" id="men-products">
    <?php 
        if(mysqli_num_rows($result) > 0){
            while($products = mysqli_fetch_assoc($result)){
    ?>
    <div class="card">
      <a href="desc.php?id=<?= $products['product_id']; ?>">
      <img src="./images/<?php echo $products["image"]; ?>" alt="" title="<?= $products["name"]; ?>"></a>
      <div class="card-content">
        <h4><?= $products["name"]; ?></h4>
        <p>RS: <?= $products["original_price"]; ?> | ⭐ 5.0</p>
        <a href="shopnow.php"><button class="btn">Shop Now</button></a>
      </div>
    </div>
    <?php
            }
        }
    ?>
  </div>
   <!-- Women's Collection-->
  <h2 class="section-title"> Women's Collection</h2>
  <p class="section-subtitle">Top picks for the season </p>
  <div class="product-grid" id="women-products">
   <?php 
        if(mysqli_num_rows($result1)>0){
            while($women = mysqli_fetch_assoc($result1)){
        ?>
    <div class="card">
      <a href="wdesc.php?id=<?= $women['product_id']; ?>">
          <img src="./images/<?php echo $women["image"]; ?>" alt=""
                    title="<?= $women["name"]; ?>"></a>
    <div class="card-content">
        <h4><?= $women["name"]; ?></h4>
        <p>RS:
          <?= $women["original_price"]; ?> | ⭐ 5.0
        </p>
        <a href="shopnow.php"><button class="btn">Shop Now</button></a>
    </div>
    </div>
    <?php
          }  }
?>
</div>
  </div>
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