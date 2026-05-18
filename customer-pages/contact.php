<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us — InstaKey</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/style.css">
  <link rel="stylesheet" href="../styles/contact.css">
</head>
<body>

 
  <!-- TEMP: header copied from HTML — replace with <?php include "../shared/header.php"; ?> when Student 1 delivers it -->
  <?php include '../shared/header.php';?>

  <!-- TEMP: nav copied from HTML — replace with <?php include "../shared/nav.php"; ?> when Student 1 delivers it -->
  <?php include '../shared/nav.php';?>

 

  <section id="contact-section">

    <div class="section-header">
      <h2 class="section-title">Contact Us</h2>
    </div>

    <div class="contact-grid">

      <div id="contact-info">

        <div>
          <div class="contact-brand">INSTA <span>KEY</span></div>
          <p class="contact-tagline">
            We're here to help — reach out any time and our team will get back to you
            within 24 hours.
          </p>
        </div>

        <hr class="contact-divider">

        <div class="contact-detail-list">

          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                <circle cx="12" cy="9" r="2.5"/>
              </svg>
            </div>
            <div>
              <p class="contact-detail-label">Address</p>
              <p class="contact-detail-value">
                King Fahd Road, Al Olaya District<br>
                Riyadh 12214, Saudi Arabia
              </p>
            </div>
          </div>

          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.09 5.18 2 2 0 0 1 5.07 3h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L9.09 10.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
              </svg>
            </div>
            <div>
              <p class="contact-detail-label">Phone</p>
              <p class="contact-detail-value">
                <a href="tel:+966112345678">+966 11 234 5678</a>
              </p>
            </div>
          </div>

          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
              </svg>
            </div>
            <div>
              <p class="contact-detail-label">Email</p>
              <p class="contact-detail-value">
                <a href="mailto:support@instakey.store">support@instakey.store</a>
              </p>
            </div>
          </div>

          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
              </svg>
            </div>
            <div>
              <p class="contact-detail-label">Support Hours</p>
              <p class="contact-detail-value">Sunday – Thursday, 9 AM – 6 PM (AST)</p>
              <span class="hours-badge">
                <span class="hours-badge-dot"></span>
                Currently open
              </span>
            </div>
          </div>

        </div>

      </div>

      <div id="map-container">
        <div class="map-header">
          <div>
            <h3>Our Location</h3>
            <p>King Fahd Road, Al Olaya District, Riyadh</p>
          </div>
          <button class="map-reset-btn" onclick="resetMap()">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
              <path d="M3 3v5h5"/>
            </svg>
            Back to Store
          </button>
        </div>
        <iframe
          id="store-map"
          src="https://maps.google.com/maps?q=King+Fahd+Road+Al+Olaya+Riyadh+Saudi+Arabia&output=embed"
          width="100%"
          height="400"
          style="border:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          title="InstaKey store location">
        </iframe>
      </div>

    </div>

  </section>

  <script>
    const MAP_SRC = "https://maps.google.com/maps?q=King+Fahd+Road+Al+Olaya+Riyadh+Saudi+Arabia&output=embed";

    function resetMap() {
      const iframe = document.getElementById("store-map");
      iframe.src = "";
      iframe.src = MAP_SRC;
    }
  </script>

  <!-- TEMP: footer copied from HTML — replace with <?php include "../shared/footer.php"; ?> when Student 1 delivers it -->
  <?php include '../shared/footer.php';?>

</body>
</html>
