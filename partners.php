<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partners | Divine Skills College</title>
    <script src="https://kit.fontawesome.com/59886a4f08.js" crossorigin="anonymous"></script>
    <link rel="icon" type="image/x-icon" href="images/favicon_io/favicon.ico">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="fixed-headers">
        <header class="top">
            <div class="container top-navbar">
                <nav>
                    <ul>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="downloads.php">Downloads</a></li>
                        <li><a href="media.php">Media</a></li>
                        <li><a href="team.php">Our Team</a></li>
                        <li><a href="partners.php">Partners</a></li>
                    </ul>
                </nav>
            </div>
        </header>
        <header class="main-navbar">
            <div class="container">
                <div class="logo-group">
                  <a href="index.php">
                <img src="images/favicon_io/android-chrome-192x192.png" width="50px" height="50px">
              </a>
                <h1 class="logo">Divine Skills College</h1>
                </div>
                <nav>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About us</a></li>
                        <diV class="dropdown">
                            <button class="dropbtn">
                        <li><a>Faculties</a></li>
                            </button>
                            <div class="dropdown-content">
                                <a href="tailoring.php">SCHOOL OF TAILORING & GARMENT MAKING</a>
                                <a href="food.php">SCHOOL OF FOOD & BEVERAGE PRODUCTION</a>
                                <a href="beauty.php">SCHOOL OF HAIR DRESSING & BEAUTY THERAPY(COSMETOLOGY)</a>
                                <a href="computing.php">SCHOOL OF COMPUTING & IT</a>
                            </div>
                        </diV>
                        <li><a href="enrollment.php">Enrollment</a></li>
                        <li><a href="courses.php">Courses</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </nav>
            </div>
        </header>
      </div>
      <section class="partners-carousel">
        <h2>Our Partners</h2>
        <div class="swiper-container">
          <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="images/NITA.png" alt="NITA"></div>
            <div class="swiper-slide"><img src="images/KNEC.png" alt="KNEC"></div>
            <div class="swiper-slide"><img src="images/TVET.png" alt="TVET"></div>
          </div>
        </div>
      </section>
      
      <script>
        const swiper = new Swiper('.swiper-container', {
          loop: true,
          slidesPerView: 4,
          spaceBetween: 40,
          autoplay: {
            delay: 2000,
            disableOnInteraction: false,
          },
          breakpoints: {
            768: {
              slidesPerView: 3
            },
            480: {
              slidesPerView: 2
            },
            320: {
              slidesPerView: 1
            }
          }
        });
      </script>

      <footer class="footer">
        <div class="footer-container">
          <div class="footer-logo">
            <img src="images/favicon_io/divine-removebg-preview.png" alt="Logo" width="150" height="150">
            <div class="social-icons">
              <h1>Contact Us</h1>
              <a href="#"><i class="fa-brands fa-facebook"></i></a>
              <a href="#"><i class="fa-brands fa-instagram"></i></a>
              <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
          </div>
      
          <div class="footer-links">
            <h3 style="text-decoration: underline;">Quick Links</h3>
            <ul>
              <li><a href="about.php">About</a></li>
              <li><a href="about.php">History</a></li>
              <li><a href="courses.php">Academics</a></li>
              <li><a href="contact.php">Contacts</a></li>
            </ul>
          </div>
      
          <div class="footer-links">
            <h3 style="text-decoration: underline;">Schools</h3>
            <ul>
              <li><a href="tailoring.php">School of Tailoring & Garment Making </a></li>
              <li><a href="food.php">School of Food & Beverage Production</a></li>
              <li><a href="beauty.php">School of Hair Dressing & Beauty</a></li>
              <li><a href="computing.php">School of Computing & IT</a></li>
            </ul>
          </div>
      
          <div class="footer-links">
            <ul>
              <li><a href="#">Terms & Conditions</a></li>
              <li><a href="#">Privacy Policy</a></li>
            </ul>
          </div>
        </div>
      
        <div class="footer-bottom">
          <p>&copy; Copyright Divine Skills College 2025. All Rights Reserved.</p>
        </div>
      </footer>
</body>
</html>