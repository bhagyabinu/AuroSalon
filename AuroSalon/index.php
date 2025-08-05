

  <?php include 'includes/header.php'; ?>

  <section id="hero" class="hero">
   
    <div class="slider-wraper">
      <div class="hero-text">
           <h2>Begin Your Beautiful Journey With Us</h2>
  <p>Where You Will Meet The Best in The Sri Lankan Beauty Industry</p>
      </div>
 
  <div class="slider">
    <div class="slider-track">
      <img id="slide-1" class="slider-img" src="assets/images/hero-img1.jpg" alt="hero-img">
      <img id="slide-2"  class="slider-img" src="assets/images/hero-img2.jpg" alt="hero-img">
      <img id="slide-3" class="slider-img" src="assets/images/hero-img3.jpg" alt="hero-img">
      <img id="slide-4" class="slider-img" src="assets/images/hero-img4.jpg" alt="hero-img">
    </div>
  </div>
</div>

  </section>

 <section id="about">
  <h2>About Us</h2>
  <div class="about">
    <div class="about-text">
      <p>Welcome to <strong>Auro Salon</strong>! At Auro Salon, we believe that beauty is more than just an external appearance. It's about confidence, inner joy, and unleashing the radiance within you. The name "Auro" symbolizes light, brilliance, and a golden glow — and our vision is to illuminate your inner light and enhance your natural beauty.</p>
      <p><strong>Our Mission:</strong> To provide a comfortable, relaxing, and personalized experience while delivering the highest quality beauty services. We combine the latest trends, advanced techniques, and the skilled hands of our experienced professionals.</p>
      <p><strong>Our Services:</strong> From expert hairstyling to rejuvenating skincare treatments, precise nail care, and exquisite bridal makeovers, we use only the best products and methods.</p>
      <p><strong>Our Team:</strong> Creative professionals passionate about helping you glow. They personalize every service to your unique needs and personality.</p>
    </div>
    <div class="about-image">
      <img src="assets/images/about-us-img.jpg" alt="Auro Salon" />
    </div>
  </div>
</section>


  <section id="services" class="services-section">
  <h2>Our Services & Products</h2>
  <div class="services-container">
    <div class="services-image">
      <img src="assets/images/services-img.jpg" alt="Beauty products and services" />
    </div>
    <div class="services-text">
      <p>
        At <strong>Auro Salon</strong>, we offer a wide range of personalized beauty services using high-quality products tailored to your unique style. Whether you're preparing for your big day or simply need some pampering, we've got you covered.
      </p>
      <ul>
        <li><strong>Hair Care:</strong> Haircuts, coloring, highlights, treatments, and styling tailored to your face and lifestyle.</li>
        <li><strong>Skin Care:</strong> Facials, cleansing treatments, and rejuvenation techniques using dermatologically trusted products.</li>
        <li><strong>Nail Services:</strong> Classic and gel manicures/pedicures, nail art, and strengthening treatments.</li>
        <li><strong>Bridal Makeovers:</strong> Customized packages for your special day including hair, makeup, and skincare prep.</li>
        <li><strong>Product Range:</strong> We use and sell top salon-grade brands that keep your beauty long-lasting — including hair oils, serums, creams, and more.</li>
      </ul>
    </div>

    
  </div>
</section>


 <section id="portfolio">
  <div class="story-intro">
    <h2 class="section-title">Auro Salon: Our Story</h2>

  <p>
    At <strong>Auro Salon</strong>, we believe that beauty is more than just external appearance; 
    it's about radiating light from within. Auro Salon began with this simple, profound philosophy.
  </p>

  <p>
    Our story started in <strong>2023</strong>, driven by the passionate vision of 
    <strong>Ms. Anusha</strong> and her talented team. Her dream was to create a space that offered more than 
    just a haircut, makeup, or nail service. She envisioned a unique sanctuary where clients could 
    escape the demands of daily life, take time for themselves, and discover their inner brilliance.
  </p>

  <p>
    The name <em>"Auro"</em> symbolizes <strong>light</strong> and a <strong>golden glow</strong>. 
    This is the very essence of our salon. With every service, our goal is to enhance your natural beauty 
    and unleash the hidden radiance within you. We believe that with the right care and a professional 
    touch, anyone can experience their own <em>“golden hour.”</em>
  </p>

  <p>
    Throughout our journey, we've continuously embraced modern techniques and high-quality products. 
    Our team of skilled professionals is dedicated to staying updated with the latest trends, 
    ensuring that you receive nothing but the best.
  </p>

  <p>
    Today, Auro Salon is known for its excellence, trust, and personalized service. Seeing each client 
    leave with newfound confidence and a radiant smile is our greatest joy.
  </p>

  <p>
    <strong>Auro Salon</strong> isn't just a salon — it's a place where your beauty awakens and your 
    inner light shines bright.
  </p>

  <p><em>We warmly invite you to be a part of our story.</em></p>
  </div>

  <div class="gallery-section">
    <h3>Our Work</h3>
    <div class="gallery">
                 <?php
                 $sql = "SELECT image_url FROM gallery_images ORDER BY uploaded_at DESC";
                  $result = $conn->query($sql);
                 while($row = $result->fetch_assoc()): ?>
                   <div class="box">
                   <img src="<?php echo $row['image_url']; ?>" alt="Gallery image">
                 </div>
                 <?php endwhile; ?>
    
  </div>

  <div class="achievements">
    <h3>Our Achievements</h3>
    <ul>
      <li>🏆 <strong>SLWA Achievers Award 2025</strong></li>
      <li>🏅 <strong>Sri Lanka Iconic Awards 2025:</strong> Most Popular Bridal & Beauty Salon</li>
    </ul>
  </div>

  <div class="cta-story">
    <p>✨ Auro Salon isn't just a salon — it's where your beauty awakens and your inner light shines. ✨</p>
    <a href="#contact" class="cta-button">Join Our Journey</a>
  </div>
</section>


<section id="pricing">
  <h2>Our Services & Pricing</h2>
  <p class="pricing-note">
  <strong>Note:</strong> All listed prices are starting rates. Final pricing may vary based on individual hair type, service complexity, and personalized requirements. For accurate quotes, we recommend a consultation with one of our professionals.
</p>
  
  <?php


  if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
  }

  // Fetch service data
  $sql = "SELECT main_category, sub_category, service_name, price FROM services ORDER BY main_category, sub_category, service_name";
  $result = $conn->query($sql);

  $services = [];
  while ($row = $result->fetch_assoc()) {
      $main = $row['main_category'];
      $sub = $row['sub_category'];
      $services[$main][$sub][] = $row;
  }
  ?>

  <?php foreach ($services as $main_category => $subcategories): ?>
    <div class="main-category">
      <h3><?= htmlspecialchars($main_category) ?></h3>

      <?php foreach ($subcategories as $sub_category => $items): ?>
        <div class="sub-category">
          <h4><?= htmlspecialchars($sub_category) ?></h4>
          <ul class="service-list">
            <?php foreach ($items as $item): ?>
              <li class="service-item">
                <span><?= htmlspecialchars($item['service_name']) ?></span>
                <span>
                  <?= ($item['price'] > 0) ? 'LKR ' . number_format($item['price']) : 'Consultation' ?>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</section>


  

  <!-- Include Footer -->
  <?php include 'includes/footer.php'; ?>

  <script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener("click", function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute("href")).scrollIntoView({
          behavior: "smooth"
        });
      });
    });


document.addEventListener('DOMContentLoaded', () => {
  const track = document.querySelector('.slider-track');
  const slides = document.querySelectorAll('.slider-img');
  let index = 0;
  const total = slides.length;

  setInterval(() => {
    index = (index + 1) % total;
    track.style.transform = `translateX(-${index * 100}vw)`;
  }, 3000); // 3-second interval
});



  </script>
  
</body>
</html>
