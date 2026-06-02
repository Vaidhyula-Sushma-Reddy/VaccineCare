<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Parent Dashboard - VaccineCare</title>
  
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
    .nav-link.btn-white:hover {
      text-decoration: underline;
      background: none;
      color: white !important;
    }

    .container {
      padding: 40px;
      text-align: center;
    }

    /* Primary Button */
    .primary-btn {
      background: #004080;
      color: white;
      border: none;
      padding: 10px 20px;
      margin-top: 15px;
      border-radius: 5px;
      cursor: pointer;
    }
    .primary-btn:hover {
      background: #0066cc;
    }

    /* Modal */
    .modal {
      display: none;
      position: fixed;
      z-index: 10;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
    }
    .modal-content {
      background: #fff;
      margin: 10% auto;
      padding: 25px;
      border-radius: 10px;
      width: 350px;
      text-align: left;
      position: relative;
    }
    .modal-content h3 {
      margin-bottom: 15px;
    }
    .modal-content label {
      display: block;
      margin: 10px 0 5px;
    }
    .modal-content input, .modal-content select {
      width: 100%;
      padding: 8px;
      margin-bottom: 15px;
    }
    .close {
      position: absolute;
      top: 10px; right: 15px;
      font-size: 20px;
      cursor: pointer;
    }

    /* Dashboard Popup */
    /* Dashboard Popup */
/* Dashboard Popup */
.popup-card {
  display: none;
  position: absolute;
  top: 70px; /* some space below navbar */
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  width: 220px;
  padding: 15px;
  text-align: center;
  z-index: 1050;
}

.popup-card .close {
  position: absolute;
  top: 8px;
  right: 10px;
  font-size: 20px;
  color: #333;
  cursor: pointer;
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

#childrenContainer {
  display: grid;
  grid-template-columns: repeat(1, 1fr); /* 2 cards per row */
  gap: 10px;
  justify-items: center;
}

.child-card {
  width: 350px; 
  height: 280px; /* square box */
  border: 1px solid #ddd;
  border-radius: 10px;
  background: #fff;
  padding: 20px;
  text-align: center;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}
.child-avatar {
  width: 70px;
  height: 70px;
  margin-bottom: 15px;
}


.child-info {
  flex: 1;
}


    footer {
      background: linear-gradient(90deg, #003366, #0056b3);
      color: white;
      text-align: center;
      padding: 15px 0;
      position: fixed;
      width: 100%;
      bottom: 0;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Parent Dashboard</a>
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
            <!-- Dashboard Popup -->
            <div id="dashboardPopup" class="popup-card">
              <span class="close" id="closeDashboard">&times;</span>
              <div class="popup-content">
              <img src="../assets/images/parent-icon.png" alt="Parent Icon" class="popup-icon">
              <p class="popup-name">Parent User</p>
              <p class="text-muted small">Role: Parent</p>
              <button class="btn btn-sm btn-outline-primary w-100 my-2">Profile</button>
              <a href="../index.php" class="btn btn-sm btn-danger w-100">Logout</a>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="addChildBtn" style="cursor:pointer;">
              <img src="../assets/images/add-removebg-preview.png" alt="abc" style="height:20px; margin-right:5px;">
              Add Child
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>


  <!-- Main Section -->
  <main class="container">
    <div id="childrenContainer">
      <h2 id="noChildrenMsg">No children found</h2>
    </div>
  </main>

  <!-- Add Child Modal -->
  <div id="childModal" class="modal">
    <div class="modal-content">
      <span class="close" id="closeModal">&times;</span>
      <h3>Add New Child</h3>
      <form id="addChildForm">
        <label>Child Name</label>
        <input type="text" id="childName" placeholder="Enter child name" required>
        
        <label>Date of Birth</label>
        <input type="date" id="childDob" required>

        <label>Gender</label>
        <select id="childGender" required>
          <option value="">Select gender</option>
          <option>Male</option>
          <option>Female</option>
          <option>Other</option>
        </select>
        
        <button type="submit" class="primary-btn">Add Child</button>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    &copy; 2025 VaccineCare. All Rights Reserved.
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom JS -->
  <script>
    const modal = document.getElementById("childModal");
    const addBtn = document.getElementById("addChildBtn");
    const closeModal = document.getElementById("closeModal");

    addBtn.onclick = () => modal.style.display = "block";
    closeModal.onclick = () => modal.style.display = "none";
    window.onclick = (e) => { if(e.target == modal) modal.style.display = "none"; }

    // Dashboard popup
    const dashboardBtn = document.getElementById("dashboardBtn");
    const dashboardPopup = document.getElementById("dashboardPopup");
    const closeDashboard = document.getElementById("closeDashboard");

    // Dashboard popup toggle
dashboardBtn.onclick = () => {
  dashboardPopup.style.display = 
    dashboardPopup.style.display === "block" ? "none" : "block";
};

// Close with X
closeDashboard.onclick = () => dashboardPopup.style.display = "none";


    // Add child dynamically
    const addChildForm = document.getElementById("addChildForm");
    const childrenContainer = document.getElementById("childrenContainer");
    const noChildrenMsg = document.getElementById("noChildrenMsg");
    const noChildrenDesc = document.getElementById("noChildrenDesc");

    addChildForm.addEventListener("submit", function(e) {
      e.preventDefault();

      const name = document.getElementById("childName").value;
      const dob = document.getElementById("childDob").value;
      const gender = document.getElementById("childGender").value;

      // hide "No children" msg
      if (noChildrenMsg) noChildrenMsg.style.display = "none";
      if (noChildrenDesc) noChildrenDesc.style.display = "none";

      // create child card
      const card = document.createElement("div");
card.className = "child-card";
card.innerHTML = `
  <img src="../assets/images/child-avatar.png" alt="Child Avatar" class="child-avatar">
  <h5>${name}</h5>
  <p><strong>DOB:</strong> ${dob}</p>
  <p><strong>Gender:</strong> ${gender}</p>
  <a href="../children/view.php?id=${Date.now()}" class="btn btn-primary btn-sm mt-2">View Child</a>
`;
childrenContainer.appendChild(card);


      // close modal
      modal.style.display = "none";
      addChildForm.reset();
    });
  </script>
</body>
</html>   