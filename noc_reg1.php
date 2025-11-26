<?php
// noc_application.php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Apply for NOC Certificate - Labour Department</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { 
      background-color: #d6e1ef;
      font-family: Arial, sans-serif;
      transition: all 0.3s ease;
    }
    
    .navbar {
      background-color: rgb(155, 205, 255);
      color: white;
      padding: 10px;
      transition: all 0.3s ease;
    }
    
    .nav-logo {
      height: 150px;
      width: 170px;
      margin-right: 50px;
    }
    
    .nav-logo1 {
      height: 150px;
      width: 250px;
      margin-right: 1px;
    }
    
    h1, h2 {
      color: navy;
      margin: 0;
      font-size: 3rem;
      text-align: justified;
    }
    
    h2 {
      font-size: 2rem;
    }
    
    h3 {
      text-align: center;
      margin: 20px 0;
      color: rgb(10, 38, 66);
    }
    
    .form-container {
      max-width: 900px;
      margin: 30px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .form-header {
      background-color: rgb(0, 141, 187);
      color: #00008B;
      padding: 15px;
      border-radius: 8px 8px 0 0;
      text-align: center;
      font-size: 1.8rem;
      font-weight: bold;
      margin: -30px -30px 30px -30px;
      border-bottom: 3px solid #00008B;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-group label {
      font-weight: bold;
      margin-bottom: 8px;
      display: block;
    }
    
    .form-group .required {
      color: #dc3545;
      margin-left: 5px;
    }
    
    .form-control {
      width: 100%;
      padding: 12px;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 1rem;
    }
    
    .form-control:focus {
      border-color: #60a5fa;
      box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.3);
    }
    
    .submit-button {
      background-color: rgb(0, 64, 147);
      color: #fff;
      padding: 14px 30px;
      border: none;
      border-radius: 8px;
      font-size: 1.1rem;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .submit-button:hover {
      background-color: rgb(11, 88, 64);
      transform: translateY(-2px);
    }
    
    .card-section {
      background-color: #f9fafb;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      padding: 20px;
      margin-top: 25px;
    }
    
    .card-section-title {
      font-size: 1.3rem;
      font-weight: bold;
      color: #00008B;
      margin-bottom: 15px;
      border-bottom: 2px solid #ADD8E6;
      padding-bottom: 8px;
    }
    
    /* Theme styles */
    .theme-default {
      background-color: #d6e1ef;
      color: #000000;
    }
    
    .theme-default .navbar {
      background-color: rgb(155, 205, 255) !important;
      color: white;
    }
    
    .theme-default .header-bar {
      background-color: #1c1f22 !important;
      color: white !important;
    }
    
    .theme-dark .btn-primary {
      background-color: #333 !important;
      color: #fff !important;
    }
    
    .theme-high-contrast {
      background-color: #000000;
      color: #ffff00;
    }
    
    .theme-high-contrast .navbar,
    .theme-high-contrast .header-bar,
    .theme-high-contrast footer {
      background-color: #000000 !important;
      color: #ffff00 !important;
      border: 1px solid #ffff00;
    }
    
    .theme-high-contrast .form-container,
    .theme-high-contrast .form-control {
      background-color: #000000 !important;
      color: #ffff00 !important;
      border: 1px solid #ffff00;
    }
    
    .theme-high-contrast h1,
    .theme-high-contrast h2,
    .theme-high-contrast h3,
    .theme-high-contrast .form-label,
    .theme-high-contrast a {
      color: #ffff00 !important;
    }
    
    .theme-black-grey {
      background-color: #000000;
      color: #e0e0e0;
    }
    
    .theme-black-grey .navbar,
    .theme-black-grey .header-bar,
    .theme-black-grey footer {
      background-color: #222222 !important;
      color: #ffffff !important;
      border-bottom: 2px solid #555555;
    }
    
    .theme-black-grey .form-container,
    .theme-black-grey .form-control {
      background-color: #222222 !important;
      color: #e0e0e0 !important;
      border: 1px solid #555555;
    }
    
    .accessibility-bar {
      background-color: #343a40;
      color: white;
      padding: 8px 0;
      transition: all 0.3s ease;
    }
    
    .theme-high-contrast .accessibility-bar {
      background-color: #000 !important;
      color: #ffff00 !important;
    }
    
    .btn-font {
      background-color: rgb(3, 48, 88);
      color: white;
      border: none;
      border-radius: 3px;
      width: 30px;
      height: 30px;
      margin-right: 5px;
      cursor: pointer;
    }
    
    .theme-high-contrast .btn-font {
      background-color: #ffff00 !important;
      color: #000 !important;
    }
    
    .theme-btn {
      width: 30px;
      height: 30px;
      border: 4px solid;
      margin-left: 5px;
      display: inline-block;
      cursor: pointer;
    }
    
    .header-bar {
      background-color: #1c1f22;
      color: white;
      padding: 10px 20px;
      transition: all 0.3s ease;
    }
    
    .header-bar .title {
      margin: 0 auto;
      font-size: 1.3rem;
      font-weight: bold;
    }
    
    @media (max-width: 768px) {
      h1, h2 {
        font-size: 1.5rem;
        text-align: center;
        color: #202059;
      }
      
      .nav-logo {
        height: 100px;
        width: 120px;
        margin-right: 20px;
      }
      
      .nav-logo1 {
        height: 100px;
        width: 180px;
      }
    }
  </style>
</head>
<body class="theme-default">
  <!-- Accessibility Bar -->
  <div class="container-fluid accessibility-bar">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-12">
          <a href="#" id="screen-reader" style="color:white;" title="Screen Reader Access">
            <i class="fas fa-volume-up"></i>
            <strong style="font-size: 12px;"> SCREEN READER &nbsp; ||</strong>
          </a>        
          <button id="btn-increase" class="btn-font" title="Increase Font Size">A+</button>
          <button id="btn-orig" class="btn-font" title="Normal Font Size">A</button>
          <button id="btn-decrease" class="btn-font" title="Decrease Font Size">A-</button>         
          <div class="social_buttons" style="float:right;">
            <i class="fas fa-calendar"></i>
            <span id="current-date-time"></span>
            <a class="theme-btn" id="default-color" style="background:#fff !important; color:#000 !important; border-color: #1e1e1e;" href="#" title="Default Theme"></a>
            <a class="theme-btn" id="high-contrast" style="background:#000 !important; color:yellow !important; border-color: #d0960c;" href="#" title="High Contrast"></a>
            <a class="theme-btn" id="black-grey" style="background:#333 !important; color:#fff !important; border-color: #999;" href="#" title="Black & Grey Contrast"></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Navbar -->
  <div class="navbar d-flex justify-content-between align-items-center">
    <img src="National Emblem.jpg" alt="Emblem" class="nav-logo" />
    <div class="d-flex align-items-center">
      <div class="text-center">
        <h1><b>LABOUR DEPARTMENT</b></h1>
        <h2><b>A&N ADMINISTRATION</b></h2>
      </div>
    </div>
    <div>
      <img src="Labour Dept.jpg" alt="Logo" class="nav-logo1" />
    </div>
  </div>

  <!-- ONLINE SERVICES HEADER BAR -->
  <div class="header-bar d-flex justify-content-between align-items-center">
    <div class="title">ONLINE SERVICES PORTAL</div>
   <a href="index.php" class="btn btn-primary">Home</a>
  </div>

  <!-- Main Form Content -->
  <div class="container my-5">
    <div class="form-container">
      <div class="form-header">
        APPLICATION FORM
      </div>
      <form action="noc_certificate.php" method="POST">
        <div class="card-section">
          <h3 class="card-section-title">Work Detail</h3>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="work_name">Name Of Work <span class="required">*</span></label>
                <input type="text" id="work_name" name="work_name" class="form-control" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="work_address">Work Place Address <span class="required">*</span></label>
                <input type="text" id="work_address" name="work_address" class="form-control" required>
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="state">State <span class="required">*</span></label>
                <select id="state" name="state" class="form-control" required>
                  <option value="">Please Select</option>
                  <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="district">District <span class="required">*</span></label>
                <select id="district" name="district" class="form-control" required>
                  <option value="">Please Select</option>
                  <option value="South Andaman">South Andaman</option>
                  <option value="North & Middle Andaman">North & Middle Andaman</option>
                  <option value="Nicobar">Nicobar</option>
                </select>
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="tehsil">Tehsil <span class="required">*</span></label>
                <select id="tehsil" name="tehsil" class="form-control" required>
                  <option value="">Please Select</option>
                  <option value="Port Blair">Port Blair</option>
                  <option value="Ferrargunj">Ferrargunj</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="village">Village <span class="required">*</span></label>
                <select id="village" name="village" class="form-control" required>
                  <option value="">Please Select</option>
                  <option value="Garacharma">Garacharma</option>
                  <option value="Haddo">Haddo</option>
                </select>
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="postal_code">Postal Code <span class="required">*</span></label>
                <input type="text" id="postal_code" name="postal_code" class="form-control" pattern="\d{6}" title="Please enter a 6-digit postal code" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="award_agreement_no">Work Agreement No <span class="required">*</span></label>
                <input type="text" id="award_agreement_no" name="award_agreement_no" class="form-control" required>
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="date_award_of_work">Date Award Of Work <span class="required">*</span></label>
                <input type="date" id="date_award_of_work" name="date_award_of_work" class="form-control" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="date_completion_of_work">Date Of Completion Of Work <span class="required">*</span></label>
                <input type="date" id="date_completion_of_work" name="date_completion_of_work" class="form-control" required>
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="number_of_workers_engaged">Number Of Worker Engaged <span class="required">*</span></label>
                <input type="number" id="number_of_workers_engaged" name="number_of_workers_engaged" class="form-control" min="1" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="principal_employer_name">Name Of Principal Employer <span class="required">*</span></label>
                <input type="text" id="principal_employer_name" name="principal_employer_name" class="form-control" required>
              </div>
            </div>
          </div>
          
          <div class="form-group">
            <label for="applicant_name">Applicant/Company Name <span class="required">*</span></label>
            <input type="text" id="applicant_name" name="applicant_name" class="form-control" required>
                        <label for="work_agreement_file">Upload Work Agreement (PDF, max 5MB) <span class="required">*</span></label>
                        <input type="file" id="work_agreement_file" name="work_agreement_file" accept=".pdf" required>
        <div class="text-center mt-4">
          <button type="submit" class="submit-button">Submit</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-4 mt-5">
    <div class="container">
      <p class="mb-1">© 2025 All rights reserved, Contents Owned by Labour Department, A & N Administartion</p>
      <p class="mb-1">
        Designed & Developed By : National Informatics Centre, A & N Administration
      </p>
      <p class="mb-0">
        Supports:
        <i class="fab fa-firefox-browser"></i> Firefox 24.0+
        &nbsp;&nbsp;
        <i class="fab fa-chrome"></i> Google Chrome 35.0+
        &nbsp;&nbsp;
        <i class="fab fa-safari"></i> Safari 6.0+
      </p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Font Awesome -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
  
  <script>
    // Font size adjustment
   document.getElementById('btn-increase').addEventListener('click', function() {
    document.body.style.fontSize = 'larger';
});

document.getElementById('btn-orig').addEventListener('click', function() {
    document.body.style.fontSize = 'medium';
});

document.getElementById('btn-decrease').addEventListener('click', function() {
    document.body.style.fontSize = 'smaller';
});
    // Theme switching
    document.getElementById('default-color').addEventListener('click', function() {
      document.body.className = 'theme-default';
    });
    
    document.getElementById('high-contrast').addEventListener('click', function() {
      document.body.className = 'theme-high-contrast';
    });
    
    document.getElementById('black-grey').addEventListener('click', function() {
      document.body.className = 'theme-black-grey';
    });
    
    // Screen reader functionality
    document.getElementById('screen-reader').addEventListener('click', function(e) {
      e.preventDefault();
      const content = document.body.innerText;
      if ('speechSynthesis' in window) {
        const utterance = new SpeechSynthesisUtterance(content);
        window.speechSynthesis.speak(utterance);
      } else {
        alert('Text-to-speech is not supported in your browser.');
      }
    });
    
    // Display current date and time
    function updateDateTime() {
      const now = new Date();
      const options = { 
        weekday: 'short', 
        day: '2-digit', 
        month: '2-digit', 
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      };
      document.getElementById('current-date-time').textContent = 
        ' ' + now.toLocaleDateString('en-US', options).replace(/,/g, '');
    }
    
    updateDateTime();
    setInterval(updateDateTime, 60000);
    
    // Dynamic dropdowns for locations
    const locationData = {
      "South Andaman": {
        "Port Blair": ["Aberdeen", "Delanipur", "Haddo", "Junglighat"],
        "Ferrargunj": ["Bambooflat", "Chouldari", "Manjeri", "Wandoor"],
        "Little Andaman": ["Hut Bay", "Netaji Nagar", "Rabindra Nagar"],
        "Rutland Island": ["Bada Khari", "Photo Nallah"]
      },
      "North & Middle Andaman": {
        "Diglipur": ["Aerial Bay", "Kalighat", "Lamiya Bay"],
        "Mayabunder": ["Betapur", "Kadamtala", "Karmatang"],
        "Rangat": ["Bakultala", "Betapur", "Kadamtala", "Kaushalyanagar"]
      },
      "Nicobar": {
        "Car Nicobar": ["Big Lapati", "Chuckchucha", "Gandhi Nagar"],
        "Nancowry": ["Champin", "Kamorta", "Katchal"],
        "Nancowry": ["Champin", "Kamorta", "Katchal", "Trinket"],
        "Great Nicobar": ["Campbell Bay", "Vijaynagar"]
      }
    };
    
    document.getElementById('district').addEventListener('change', function() {
      const district = this.value;
      const tehsilSelect = document.getElementById('tehsil');
      tehsilSelect.innerHTML = '<option value="">Please Select</option>';
      
      if (district && locationData[district]) {
        for (const tehsil in locationData[district]) {
          const option = document.createElement('option');
          option.value = tehsil;
          option.textContent = tehsil;
          tehsilSelect.appendChild(option);
        }
      }
      
      document.getElementById('village').innerHTML = '<option value="">Please Select</option>';
    });
    
    document.getElementById('tehsil').addEventListener('change', function() {
      const district = document.getElementById('district').value;
      const tehsil = this.value;
      const villageSelect = document.getElementById('village');
      villageSelect.innerHTML = '<option value="">Please Select</option>';
      
      if (district && tehsil && locationData[district] && locationData[district][tehsil]) {
        locationData[district][tehsil].forEach(village => {
          const option = document.createElement('option');
          option.value = village;
          option.textContent = village;
          villageSelect.appendChild(option);
        });
      }
    });
  </script>
</body>
</html>