<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Fit & Flair - About Us</title>
    <link rel="stylesheet" href="aboutus.css">
    <style>
       
</style>
</head>

<body>

    <!-- Header -->
    <header class="header">
        <div class="hamburger" id="hamburger">&#9776;</div>
        <div id="d1">FIT & FLAIR</div>
        <nav id="d2"class="nav-links">
            <ul>
                <li><a href="home.php">HOME</a></li>
        <LI class="nav1"><a href="aboutus.php">ABOUT US</a></LI>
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

    <!-- About Us Card -->
    <div class="card">
        <div class="about-text">
            <h1>ABOUT US</h1>
            <p><strong>Fit & Flair</strong> is more than just a fashion brand — it’s a movement of confidence,
                individuality, and timeless elegance. Born out of a passion for self-expression and modern design, we
                aim to redefine what it means to dress with purpose.</p>
            <p>Every piece we create is a fusion of bold creativity and classic sophistication. From elevated essentials
                to statement silhouettes, our collections are designed to empower you — whether you're walking into a
                boardroom or out with friends.</p>
            <p>We believe fashion should make you feel something. That’s why we obsess over the details, embrace ethical
                craftsmanship, and build every collection to inspire confidence in those who wear it.</p>
            <div class="extra-content" id="extraContent">
                <p>At Fit & Flair, sustainability is woven into our story. We are committed to mindful production and
                    high-quality fabrics that not only look beautiful but last. Our team of designers, creators, and
                    stylists bring a shared vision to life: to help you feel powerful in what you wear.</p>
                <p>Whether you're drawn to minimalist tones or daring designs, we celebrate all styles and stories.
                    You’re not just wearing an outfit — you’re making a statement. One that says: “This is me.”</p>
                <p><em>Join the Fit & Flair community — where fashion meets authenticity, and style meets soul.</em></p>
            </div>

            <button class="btn" id="readMoreBtn">Read More</button>
        </div>

        <div class="about-image">
            <img src="./images/pexels-august-de-richelieu-4428045.jpg" alt="Team Image">
        </div>
    </div>
    <!-- footer -->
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

    <!-- JavaScript: addEventListener for Read More -->
    <script>
        const btn = document.getElementById("readMoreBtn");
        const content = document.getElementById("extraContent");

        btn.addEventListener("click", function () {
            if (content.style.display === "block") {
                content.style.display = "none";
                btn.textContent = "Read More";
            } else {
                content.style.display = "block";
                btn.textContent = "Read Less";
            }
        });
  const hamburger = document.getElementById('hamburger');
  const navLinks = document.querySelector('.nav-links');

  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
  });
    </script>

</body>

</html>