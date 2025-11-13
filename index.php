<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Divine Skills College</title>
    <!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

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
            <img src="images/favicon_io/android-chrome-192x192.png" width="50px" height="50px" >
            </a>
            <h1 class="logo">Divine Skills College</h1>
      
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About us</a></li>
                    <diV class="dropdown">
                        <button class="dropbtn">
                    <li><a href="">Faculties</a></li>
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
    <!-- <div class="flip-container">
        <div class="flipper">
          <div class="front">
            <img src="images/home2.png" alt="Front">
          </div>
          <div class="back">
            <img src="images/home1.png" alt="Back">
          </div>
        </div>
      </div> -->

<!--Slideshow container-->
<div class="slideshow-container">
 <div class="mySlides fade">
    <div class="numbertext">1 / 4</div>
    <img src="images/h5.jpg" style="width:100%" >
    <div class="text"></div>
</div>

<div class="mySlides fade">
    <div class="numbertext">2 / 4</div>
    <img src="images/h2.jpg" style="width:100%">
    <div class="text"></div>
</div>


<div class="mySlides fade">
    <div class="numbertext">3 / 4</div>
    <img src="images/h3.jpg" style="width:100%">
    <div class="text"></div>
</div>

<div class="mySlides fade">
    <div class="numbertext">4 / 4</div>
    <img src="images/h4.jpg" style="width:100%">
    <div class="text"></div>
</div>
<!--Next and previous buttons-->
<a class="prev" onclick="plusSlides(-1)">&#10094</a>
<a class="next" onclick="plusSlides(1)">&#10095</a>


<br>

<!--The dots-->
<div style="text-align:center;">
  <span class="dot" onclick="currentSlide(1)"></span>
  <span class="dot" onclick="currentSlide(2)"></span>
  <span class="dot" onclick="currentSlide(3)"></span>
  <span class="dot" onclick="currentSlide(4)"></span>
  <span class="dot" onclick="currentSlide(5)"></span>
  </div>
</div>   


    <script>
        let slideIndex = 1;
        let autoSlideInterval;
      
        function showSlides(n) {
          let i;
          const slides = document.getElementsByClassName("mySlides");
          const dots = document.getElementsByClassName("dot");
      
          if (n > slides.length) { slideIndex = 1 }
          if (n < 1) { slideIndex = slides.length }
      
          for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
          }
          for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active", "");
          }
      
          slides[slideIndex - 1].style.display = "block";
          dots[slideIndex - 1].className += " active";
        }
      
        function plusSlides(n) {
          clearInterval(autoSlideInterval); // Stop auto to avoid skipping
          slideIndex += n;
          showSlides(slideIndex);
          startAutoSlide(); // Restart auto
        }
      
        function currentSlide(n) {
          clearInterval(autoSlideInterval);
          slideIndex = n;
          showSlides(slideIndex);
          startAutoSlide();
        }
      
        function startAutoSlide() {
          autoSlideInterval = setInterval(() => {
            slideIndex++;
            showSlides(slideIndex);
          }, 5000); // Change every 5 seconds
        }
      
        // Initialize
        window.onload = () => {
          showSlides(slideIndex);
          startAutoSlide();
        };
      </script>

<div class="containerr">
  <div class="pic-section">
  <img src="images/h7.jpg" alt="tailor pic" width="100%" height="300px">
  </div>


  <div class="text-section">
    <h1 style="font-weight: bold;">Welcome to Divine Skills College</h1>

    <p>
      Divine Skills College is a leading technical college located in Kenya Registered by TVETA and certified by NITA,
       established to address the skills development needs of young people within the ICT, Catering, Fashion,
       Hairdressing & Beauty Therapy, Event Management, and other key sectors of the Kenyan economy.</p>
    <p>
      At Divine Skills College, we believe that practical skills and hands-on experience are essential for success in today’s job market.</p>
    <p>
      That’s why we offer a range of training programs that are designed to equip our students with the skills and knowledge they 
       need to excel in their chosen field.</p>
  </div>
</div>


<div class="containerr">
<!-- Right: Text Content -->
        <div class="text-section">
          <h1 style="font-weight: bold;">Empowering Youth. Transforming Futures.</h1>
          <p>At Divine Skills College, we believe in a future where every young person has the opportunity to succeed regardless of background or financial ability.</p>
          <p>We are proud to be a driving force behind vocational and technical training that changes lives and shapes communities.</p>
          <p>Every day, we work to equip youth across Kenya with hands-on skills in high-demand fields like:</p>
          <ul>
            <li><p>Information Technology</p></li>
            <li><p>Culinary Arts & Food Production</p></li>
            <li><p>Tailoring & Fashion Design</p></li>
            <li><p>Beauty Therapy & Hairdressing, and more</p></li>
          </ul>
          <p>We understand the frustration of unemployment even for those with degrees. </p>
          <p>That’s why we encourage boldness: be willing to learn a trade. </p>
          <p>Technical skills are not a fallback, they are a pathway to independence, innovation, and prosperity.</p>
          <p>We call upon:</p>
          <ul>
            <li><p>Kenyan entrepreneurs and investors to channel their wealth into job creation and skills development.</p></li>
            <li><p>Policy makers and government agencies to ease the burden on youth entrepreneurs by addressing challenges such as taxation, licensing hurdles, and access to finance.</p></li>
          </ul>
          <p>At Divine Skills College, we are not just teaching skills, we are building confidence, character, and communities. Our students graduate with more than a certificate, they carry the values of resilience, responsibility, and readiness for the future.</p>
          <p>Join us in shaping a generation of skilled, self-reliant, and empowered youth.
            Together, we can unlock Africa’s potential, one student at a time.</p>
    
              
              
        </div>
      
        

                <div class="pic-section">
                <img src="images/h10.jpg" alt="tailor pic" width="500" height="500"><br>
                <img src="images/h9.jpg" alt="tailor pic" width="100%" height="300px">
                <img src="images/h8.jpg" alt="tailor pic" width="100%" height="300px">
                </div>
      </div>


<div class="passion-section">
  <div class="passion-text">
    <h2>We are Focused on helping out students to succeed</h2>
    <p>
      At Divine Skills College, we are moved by the plight of Kenyan youths who are unemployed
      and unable to access basic skills training courses due to lack of fees. 
      Our goal is to equip them with vocational skills training in various areas, 
      such as ICT, tailoring, food production, beauty therapy, hairdressing, among others, 
      leading them to self-reliance, poverty eradication, and economic growth. 
      Youth unemployment in Kenya and Africa as a whole has become a concern, and we 
      believe that addressing it is crucial to eliminating poverty.
    </p>
  </div>
  <div class="passion-image">
    <img src="images/h6.jpg" alt="Student with lab tools" width="400" height="400">
  </div>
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