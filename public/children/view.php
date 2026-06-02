<?php
$childName = "John Doe";
$dob = "2022-05-15";
$gender = "Male";
$parentName = "Alice Doe";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Child Details - VaccineCare</title>
<link href="../assets/css/style.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* Navbar */
html, body {
  height: 100%;
  margin: 0;
}
body {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}
.navbar {
  background: linear-gradient(90deg, #003366, #0056b3);
  height: 80px;
  position: fixed;    /* keep navbar fixed */
  top: 0;
  left: 0;
  width: 100%;
  z-index: 1100;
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

/* Sidebar */
#sidebar {
  position: fixed;
  top: 80px;          /* starts below navbar */
  left: -220px;
  width: 220px;
  height: calc(100% - 80px);  /* fills screen below navbar */
  background: #f8f9fa;
  border-right: 1px solid #ddd;
  transition: left 0.3s ease;
  z-index: 1050;
  padding: 15px;
  overflow-y: auto;   /* scroll if sidebar content is large */
}
#sidebar.active {
  left: 0;
}
#sidebar .nav-link.active {
  background-color: #0d6efd;
  color: white !important;
}

/* Sidebar Toggle Button */
#sidebarToggle {
  font-size: 1.5rem;
  background: none;
  border: none;
  color: white;
}

/* Main Content */
/* Main Content */
/* Main Content */
main {
  margin-top: 100px; /* push down to avoid overlap with navbar */
  padding: 20px;
  transition: all 0.3s ease;
  margin-left: 0;
  width: 100%;
  flex: 1;
}
main.active {
  margin-left: 220px;
  width: calc(100% - 220px);
}
/* Profile Section */
.profile-section {
  display: flex;
  justify-content: center;
  margin-top: 40px;
}

.profile-card {
  text-align: center;
  width: 320px;
  transition: transform 0.3s;
}

/* Avatar Circle */
.profile-avatar {
  width: 120px;
  height: 120px;
  background: linear-gradient(135deg, #e3e8eeff, #c8cbceaf);
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  margin: 0 auto 15px auto;
  color: white;
  font-size: 60px;
}

/* Profile Name */
.profile-name {
  font-family: 'Times New Roman', Times, serif;
  font-size: 1.6rem;
  font-weight: bold;
  margin-bottom: 10px;
}

/* Profile Details */
.profile-card p {
  font-size: 1.1rem;
  margin: 5px 0;
  color: #333;
}



/* Chatbox */
.chatbox {
  border: 1px solid #ddd;
  border-radius: 8px;
  height: 300px;
  display: flex;
  flex-direction: column;
  padding: 10px;
  background: #fff;
}
.chat-messages {
  flex: 1;
  overflow-y: auto;
  margin-bottom: 10px;
}
.chat-input {
  display: flex;
  gap: 5px;
}

/* Footer */
footer {
  background: linear-gradient(90deg, #003366, #0056b3);
  color: white;
  text-align: center;
  padding: 15px 0;
  margin-top: 20px;  /* spacing from content */
  position: relative; /* allow scrolling */
  bottom: 0;
  width: 100%;
}
  
  @media (max-width: 768px) {
  main {
    margin-left: 0;
    width: 100%;
  }
  main.active {
    margin-left: 0;   /* no shifting */
    width: 100%;      /* keep full width */
  }
  .sidebar {
    width: 220px;
    left: -220px;
    position: fixed;
    top: 0;
    height: 100%;
  }
  .sidebar.active {
    left: 0;
  }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <button id="sidebarToggle">☰</button>
    <a class="navbar-brand ms-2" href="#">VaccineCare</a>
    <div class="ms-auto">
      <span class="text-white me-3">Welcome, Parent</span>
      <a href="../index.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div id="sidebar">
  <ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link active" href="#" data-section="profile">Profile</a></li>
    <li class="nav-item"><a class="nav-link" href="#" data-section="vaccination">Vaccination Schedule</a></li>
    <li class="nav-item"><a class="nav-link" href="#" data-section="growth">Growth Monitoring</a></li>
    <li class="nav-item"><a class="nav-link" href="#" data-section="chatbot">Chatbot</a></li>
  </ul>
</div>

<!-- Main Content -->
<main>
<!-- Profile -->
 <section id="profile" class="profile-section content-section">
  <div class="profile-card">
    <!-- Profile Picture -->
    <div class="profile-avatar">
      <i class="fas fa-user"></i>
    </div>

    <!-- Profile Info -->
    <h3 class="profile-name"><?php echo $childName; ?></h3>
    <p><strong>Parent:</strong> <?php echo $parentName; ?></p>
    <p><strong>Gender:</strong> <?php echo $gender; ?></p>
    <p><strong>Age:</strong> 
      <?php
        $birthDate = new DateTime($dob);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
        echo $age;
      ?> years
    </p>
    <p><strong>DOB:</strong> <?php echo date("d-m-Y", strtotime($dob)); ?></p>
    <p><strong>Place:</strong> Hyderabad</p>
  </div>
 </section>



  <!-- Vaccination -->
  <!-- Vaccination -->
<div id="vaccination" class="content-section d-none">
  <h3>Vaccination Schedule</h3>
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <table class="table table-bordered text-center align-middle">
        <thead class="table-primary">
          <tr>
            <th>Vaccine</th>
            <th>Recommended Age / Time Period</th>
            <th>Status</th>
            <th>Date of Completion</th>
            <th class="anm-only">Update Status</th>
            <th class="anm-only">Update Date</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>BCG</td>
            <td>At Birth</td>
            <td><span class="badge bg-success">Completed</span></td>
            <td>15-06-2022</td>
            <td class="anm-only">
              <select class="form-select form-select-sm">
                <option selected>Completed</option>
                <option>Pending</option>
                <option>Upcoming</option>
              </select>
            </td>
            <td class="anm-only">
              <input type="date" class="form-control form-control-sm" value="2022-06-15">
            </td>
          </tr>
          <tr>
            <td>Polio</td>
            <td>6 weeks</td>
            <td><span class="badge bg-warning text-dark">Pending</span></td>
            <td>-</td>
            <td class="anm-only">
              <select class="form-select form-select-sm">
                <option>Completed</option>
                <option selected>Pending</option>
                <option>Upcoming</option>
              </select>
            </td>
            <td class="anm-only">
              <input type="date" class="form-control form-control-sm">
            </td>
          </tr>
          <tr>
            <td>Hepatitis B</td>
            <td>Birth, 6 & 14 weeks</td>
            <td><span class="badge bg-danger">Overdue</span></td>
            <td>-</td>
            <td class="anm-only">
              <select class="form-select form-select-sm">
                <option>Completed</option>
                <option>Pending</option>
                <option selected>Overdue</option>
              </select>
            </td>
            <td class="anm-only">
              <input type="date" class="form-control form-control-sm">
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Note -->
      <p class="text-muted small mt-3">
        <em>For now, "Update Status" and "Update Date" are only frontend placeholders. Later, backend will save these changes for ANM role.</em>
      </p>
    </div>
  </div>




  <!-- Expanded Vaccine Information -->
  <div class="card shadow-sm">
    <div class="card-body">
      <h4>Vaccine Information</h4>
      <ul class="list-group text-start">
        <li class="list-group-item">
          <strong>Hepatitis B:</strong> Prevents lifelong liver infections and cancer. Usually given at birth, 6 weeks, and 14 weeks. 
        </li>
        <li class="list-group-item">
          <strong>BCG:</strong> Prevents severe tuberculosis, especially TB meningitis in children. Given at birth.
        </li>
        <li class="list-group-item">
          <strong>Pentavalent (DPT, Hepatitis B, Hib):</strong> A single injection protecting from 5 diseases. Given at 6, 10, and 14 weeks.
        </li>
        <li class="list-group-item">
          <strong>Hib:</strong> Protects against meningitis, pneumonia, and infections of the throat and joints.
        </li>
        <li class="list-group-item">
          <strong>Diphtheria:</strong> A throat infection that can block breathing. Part of DPT / Pentavalent.
        </li>
        <li class="list-group-item">
          <strong>Tetanus:</strong> Caused by contaminated wounds, leads to severe spasms. Booster doses given every few years.
        </li>
        <li class="list-group-item">
          <strong>Pertussis (Whooping Cough):</strong> Severe coughing fits in infants. Covered in DPT / Pentavalent.
        </li>
        <li class="list-group-item">
          <strong>PCV (Pneumococcal):</strong> Protects against pneumonia, ear infections, blood infections. Given in multiple doses.
        </li>
        <li class="list-group-item">
          <strong>IPV (Injectable Polio):</strong> Protects against paralysis caused by polio. Given with OPV at different ages.
        </li>
        <li class="list-group-item">
          <strong>OPV (Oral Polio Drops):</strong> Easy-to-administer drops, part of global polio eradication campaigns.
        </li>
        <li class="list-group-item">
          <strong>Rotavirus:</strong> Oral drops preventing severe diarrhea and dehydration. Given at 6 and 10 weeks.
        </li>
        <li class="list-group-item">
          <strong>MR (Measles-Rubella):</strong> Prevents measles and rubella. First dose at 9 months, booster at 15 months.
        </li>
        <li class="list-group-item">
          <strong>JE (Japanese Encephalitis):</strong> Prevents mosquito-borne brain infection. Given in endemic areas after 9 months.
        </li>
        <li class="list-group-item">
          <strong>Vitamin A Supplementation:</strong> Improves immunity, supports healthy vision, reduces childhood infections. Given every 6 months from 9 months to 5 years.
        </li>
        <li class="list-group-item">
          <strong>DPT Booster:</strong> Maintains protection against diphtheria, pertussis, tetanus. Given at 16–24 months and again at 5 years.
        </li>
        <li class="list-group-item">
          <strong>Td (Tetanus + Diphtheria):</strong> Given at 10 and 16 years to ensure lifelong protection.
        </li>
      </ul>

      <!-- Learn More -->
      <div class="mt-3 text-center">
        <a href="https://www.unicef.org/immunization" target="_blank" class="btn btn-primary">
          Learn More About Vaccines

          
        </a>
      </div>
    </div>
  </div>
</div>


  <!-- Growth -->
 <div id="growth" class="content-section d-none">
  <h3>Growth Monitoring</h3>
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <!-- Growth Chart -->
      <canvas id="growthChart" height="120"></canvas>
    </div>
  </div>

  <!-- Growth History Table -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <h5>Growth Records</h5>
      <table class="table table-bordered text-center align-middle">
        <thead class="table-light">
          <tr>
            <th>Age</th>
            <th>Height (cm)</th>
            <th>Weight (kg)</th>
            <th>Status</th>
            <th class="anm-only">Update Height</th>
            <th class="anm-only">Update Weight</th>
            <th class="anm-only">Save</th>
          </tr>
        </thead>
        <tbody id="growthTable">
          <tr>
            <td>6 months</td>
            <td>65</td>
            <td>7</td>
            <td><span class="badge bg-success">Normal</span></td>
            <td class="anm-only"><input type="number" class="form-control form-control-sm" value="65"></td>
            <td class="anm-only"><input type="number" class="form-control form-control-sm" value="7"></td>
            <td class="anm-only"><button class="btn btn-sm btn-primary">Save</button></td>
          </tr>
          <tr>
            <td>12 months</td>
            <td>75</td>
            <td>9</td>
            <td><span class="badge bg-warning text-dark">Underweight</span></td>
            <td class="anm-only"><input type="number" class="form-control form-control-sm" value="75"></td>
            <td class="anm-only"><input type="number" class="form-control form-control-sm" value="9"></td>
            <td class="anm-only"><button class="btn btn-sm btn-primary">Save</button></td>
          </tr>
        </tbody>
      </table>
      <p class="text-muted small"><em>Note: ANM can update values, parents can only view records.</em></p>
    </div>
  </div>

  <!-- Suggestions Section -->
  <div class="card shadow-sm">
    <div class="card-body">
      <h5>Growth Suggestions</h5>
      <div id="growthSuggestions">
        ✅ Your child’s growth is within the healthy range based on WHO standards.  
      </div>
    </div>
  </div>
</div>


  <!-- Chatbot -->
  <div id="chatbot" class="content-section d-none">
    <h3>VaccineCare Assistant</h3>
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="chatbox">
          <div class="chat-messages" id="chatMessages"><div><strong>Bot:</strong> Hello! How can I help you today?</div></div>
          <div class="chat-input">
            <input type="text" id="chatInput" class="form-control" placeholder="Type your message...">
            <button class="btn btn-primary" id="sendBtn">Send</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Footer -->
<footer>
  <p class="mb-0">© 2025 VaccineCare. All rights reserved.</p>
</footer>

<script>
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('sidebarToggle');

toggleBtn.addEventListener('click', () => {
  sidebar.classList.toggle('active');
  document.querySelector('main').classList.toggle('active');
});


// Section Switching
document.querySelectorAll('#sidebar .nav-link').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    document.querySelectorAll('#sidebar .nav-link').forEach(l => l.classList.remove('active'));
    link.classList.add('active');
    document.querySelectorAll('.content-section').forEach(section => section.classList.add('d-none'));
    document.getElementById(link.dataset.section).classList.remove('d-none');
  });
});

// Growth Chart


// Dummy Chatbot
document.getElementById('sendBtn').addEventListener('click', () => {
  const input = document.getElementById('chatInput');
  const msg = input.value.trim();
  if(msg!==''){
    const chatMessages = document.getElementById('chatMessages');
    chatMessages.innerHTML += `<div><strong>You:</strong> ${msg}</div>`;
    setTimeout(() => {
      chatMessages.innerHTML += `<div><strong>Bot:</strong> I will get back with vaccine info soon!</div>`;
      chatMessages.scrollTop = chatMessages.scrollHeight;
    },500);
    input.value='';
  }
});

// Example WHO reference ranges (simplified for demo)
const whoChart = {
  "6": { minH: 63, maxH: 70, minW: 6, maxW: 8 },
  "12": { minH: 71, maxH: 80, minW: 8, maxW: 11 }
};

// Evaluate Growth
function evaluateGrowth(age, height, weight) {
  if (!whoChart[age]) return "No Data";
  const ref = whoChart[age];
  if (height < ref.minH || weight < ref.minW) return "Underweight";
  if (height > ref.maxH || weight > ref.maxW) return "Overweight";
  return "Normal";
}

// Demo Chart.js (Growth Line Chart)
const ctxGrowth = document.getElementById("growthChart");
if (ctxGrowth) {
  new Chart(ctxGrowth, {
    type: "line",
    data: {
      labels: ["6m", "12m", "18m", "24m"],
      datasets: [
        { label: "Weight (kg)", data: [7, 9, 11, 13], borderColor: "blue", tension: 0.3 },
        { label: "Height (cm)", data: [65, 75, 85, 92], borderColor: "green", tension: 0.3 }
      ]
    },
    options: { responsive: true }
  });
}


</script>
</body>
</html>
