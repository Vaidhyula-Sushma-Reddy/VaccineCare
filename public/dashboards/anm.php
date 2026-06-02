<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ANM Dashboard - VaccineCare</title>
  
  <!-- Bootstrap 5 CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    body {
      background-color: #f8f9fa;
      padding-top: 70px; /* for fixed navbar */
    }
    .navbar {
      background: linear-gradient(90deg, #003366, #0056b3);
      height: 80px;
    }
    .navbar-brand {
      font-family: 'Times New Roman', Times, serif;
      font-size: 2.5rem;
      font-weight: bold;
      color: white !important;
    }
    .navbar-nav .nav-link {
      color: white !important;
      font-size: 1.3rem;
      font-weight: 500;
      font-family: 'Times New Roman', Times, serif;
    }
    .navbar-nav .nav-link:hover {
      text-decoration: underline;
      color: white !important;
    }

    .container {
      padding: 40px;
      text-align: center;
    }

    /* Dashboard Popup */
    .popup-card {
      display: none;
      position: absolute;
      right: 20px; top: 70px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      width: 200px;
      padding: 15px;
      text-align: center;
      z-index: 20;
    }
    .popup-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
    }
    .popup-name {
      font-weight: bold;
      margin: 10px 0;
    }
    .popup-card button {
      background: #004080;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 5px;
      cursor: pointer;
    }
    .popup-card button:hover {
      background: #0066cc;
    }

    footer {
      background: linear-gradient(90deg, #003366, #0056b3);
      color: white;
      text-align: center;
      padding: 15px 0;
      position: relative;
      width: 100%;
      bottom: 0;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">ANM Dashboard</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav align-items-center">
          <li class="nav-item">
            <a class="nav-link" id="dashboardBtn">
              <img src="../assets/images/sign-removebg-preview.png" alt="abc" style="height:20px; margin-right:5px;">
              Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../index.php">
              <img src="../assets/images/logout.png" alt="abc" style="height:20px; margin-right:5px;">
              Logout
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Dashboard Popup -->
  <div id="dashboardPopup" class="popup-card">
    <div class="popup-content">
      <img src="../assets/images/parent-icon.png" alt="ANM Icon" class="popup-icon">
      <p class="popup-name">ANM User</p>
      <button id="closeDashboard">Close</button>
    </div>
  </div>

  <!-- Main Section -->
  <main class="container">
    <h2>Welcome to ANM Dashboard</h2>
    <p>Here you can manage vaccination records and assigned parents/children.</p>
  </main>

  <!-- Footer -->
  <footer>
    &copy; 2025 VaccineCare. All Rights Reserved.
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom JS -->
  <script>
    // Dashboard popup
    const dashboardBtn = document.getElementById("dashboardBtn");
    const dashboardPopup = document.getElementById("dashboardPopup");
    const closeDashboard = document.getElementById("closeDashboard");

    dashboardBtn.onclick = () => {
      dashboardPopup.style.display = dashboardPopup.style.display === "block" ? "none" : "block";
    };
    closeDashboard.onclick = () => dashboardPopup.style.display = "none";
  </script>
</body>
</html>
