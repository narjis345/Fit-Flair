<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fit & Flair - Login</title>
    <link rel="stylesheet" href="login.css">
    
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
   
    <MAIN>
    <div class="wrapper">
        <form action="">
            <h1>Login</h1>
            <div class="input-box">
                <input type="text" placeholder="Username" required>
                <img src="./images/user.png" alt="username" class="usr">
            </div>
            <div class="input-box">
                <input type="password" placeholder="Password" required>
                 <img src="./images/locked-computer.png" alt="password" class="pwd">
            </div>
            <div class="remember-forgot">
                <label><input type="checkbox">Remember Me</label>
                <a href="#">Forgot Password?</a>
            </div>
            <a href="home.php"><button type="submit" class="btn">Login</button></a>
            <div class="register-link">
                <p>Don't have an account?&nbsp; <a href="signup.php">Sign up</a></p>
            </div>
        </form>
    </div></MAIN>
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