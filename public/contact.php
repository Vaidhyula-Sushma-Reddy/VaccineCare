<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VaccineCare - Contact</title>
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body.contact-page {
      background-image: url("assets/images/contact-bg.jpg");
      background-position: center;
      background-repeat: no-repeat;
      background-size: cover;
      font-family: 'Roboto', sans-serif;
    }
    .contact-section {
      padding: 80px 0;
    }
    .contact-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .contact-card h3 {
      font-family: 'Montserrat', sans-serif;
      margin-bottom: 20px;
    }
    .form-control, .form-select, textarea {
      border-radius: 10px;
      padding: 12px;
    }
    .btn-submit {
      border-radius: 25px;
      padding: 10px;
      font-weight: 500;
    }
    .info-box {
      background: #f8f9fa;
      padding: 20px;
      border-radius: 12px;
      margin-top: 20px;
    }
    footer {
      margin-top: 40px;
    }
  </style>
</head>
<body class="contact-page">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top py-3">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.html">
      VaccineCare
    </a>
  </div>
</nav>

<!-- Contact Section -->
<section class="contact-section mt-5">
  <div class="container">
    <h2 class="text-center mb-4">Contact Us</h2>
    <p class="text-center text-muted mb-5">Have questions about vaccination schedules, growth tracking, or support? We’d love to hear from you.</p>

    <div class="row justify-content-center">
      <!-- Contact Form Centered -->
      <div class="col-md-6">
        <div class="contact-card">
          <h3 class="text-center">Send us a Message</h3>
          <form>
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" class="form-control" placeholder="Enter your name" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="tel" class="form-control" placeholder="Enter your phone number">
            </div>
            <div class="mb-3">
              <label class="form-label">Message</label>
              <textarea rows="4" class="form-control" placeholder="Write your message..." required></textarea>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-submit">Send Message</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
  <p>© 2025 VaccineCare. All rights reserved.</p>
</footer>

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
