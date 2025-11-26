<?php
session_start();

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Redirect to login if not authenticated
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
$username = $_SESSION['username'];

// Database connection
$db = new mysqli('127.0.0.1', 'root', '1234', 'mysql');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

 // Generate unique application number
    $prefix = 'NOC';
    $datePart = date('Ymd');
    $randomPart = strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
    $application_number = $prefix . '-' . $datePart . '-' . $randomPart;

// Fetch states for dropdown
$states = $db->query("SELECT id, name FROM states");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Initialize error array
    $errors = [];

    // Validate and get form data with proper checks
    $work_name = isset($_POST['work_name']) ? $db->real_escape_string(trim($_POST['work_name'])) : '';
    $work_address = isset($_POST['work_address']) ? $db->real_escape_string(trim($_POST['work_address'])) : '';
    $postal_code = isset($_POST['postal_code']) ? $db->real_escape_string(trim($_POST['postal_code'])) : '';
    $award_agreement_no = isset($_POST['award_agreement_no']) ? $db->real_escape_string(trim($_POST['award_agreement_no'])) : '';
    $date_award_of_work = isset($_POST['date_award_of_work']) ? $db->real_escape_string($_POST['date_award_of_work']) : '';
    $date_completion_of_work = isset($_POST['date_completion_of_work']) ? $db->real_escape_string($_POST['date_completion_of_work']) : '';
    $number_of_workers_engaged = isset($_POST['number_of_workers_engaged']) ? (int)$_POST['number_of_workers_engaged'] : 0;
    $principal_employer_name = isset($_POST['principal_employer_name']) ? $db->real_escape_string(trim($_POST['principal_employer_name'])) : '';
    $state_id = isset($_POST['state_id']) ? (int)$_POST['state_id'] : 0;
    $district_id = isset($_POST['district_id']) ? (int)$_POST['district_id'] : 0;
    $tehsil_id = isset($_POST['tehsil_id']) ? (int)$_POST['tehsil_id'] : 0;
    $village_id = isset($_POST['village_id']) ? (int)$_POST['village_id'] : 0;

    // Validate required fields
    if (empty($work_name)) $errors[] = "Name of work is required";
    if (empty($work_address)) $errors[] = "Work address is required";
    if (!preg_match('/^\d{6}$/', $postal_code)) $errors[] = "Postal code must be 6 digits";
    if (empty($award_agreement_no)) $errors[] = "Work agreement number is required";
    if (empty($date_award_of_work)) $errors[] = "Date of award is required";
    if (empty($date_completion_of_work)) $errors[] = "Date of completion is required";
    if ($number_of_workers_engaged <= 0) $errors[] = "Number of workers must be at least 1";
    if (empty($principal_employer_name)) $errors[] = "Principal employer name is required";
    if ($state_id <= 0) $errors[] = "State is required";
    if ($district_id <= 0) $errors[] = "District is required";
    if ($tehsil_id <= 0) $errors[] = "Tehsil is required";
    if ($village_id <= 0) $errors[] = "Village is required";

    // Validate date relationship
    if (!empty($date_award_of_work) && !empty($date_completion_of_work)) {
        $awardDate = new DateTime($date_award_of_work);
        $completionDate = new DateTime($date_completion_of_work);
        if ($completionDate <= $awardDate) {
            $errors[] = "Completion date must be after award date";
        }
    }

    // Handle file upload
    $work_agreement_path = '';
    if (isset($_FILES['work_agreement_file']) && $_FILES['work_agreement_file']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = basename($_FILES['work_agreement_file']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $new_file_name = uniqid() . '.' . $file_ext;
        $target_path = $upload_dir . $new_file_name;
        
        // Check file type and size
        if ($file_ext !== 'pdf') {
            $errors[] = "Only PDF files are allowed";
        } elseif ($_FILES['work_agreement_file']['size'] > 5 * 1024 * 1024) {
            $errors[] = "File size must be less than 5MB";
        } elseif (!move_uploaded_file($_FILES['work_agreement_file']['tmp_name'], $target_path)) {
            $errors[] = "Failed to upload file";
        } else {
            $work_agreement_path = $target_path;
        }
    } else {
        $errors[] = "Work agreement file is required";
    }

    // If no errors, proceed with database insertion
    if (empty($errors)) {
        $sql = "INSERT INTO workers (
            username,
            work_name,
            work_address,
            postal_code,
            award_agreement_no,
            date_award_of_work,
            date_completion_of_work,
            number_of_workers_engaged,
            principal_employer_name,
            work_agreement_path,
            state_id,
            district_id,
            tehsil_id,
            village_id,
            application_number,
            created_at
        ) VALUES (
            '$username',
            '$work_name',
            '$work_address',
            '$postal_code',
            '$award_agreement_no',
            '$date_award_of_work',
            '$date_completion_of_work',
            $number_of_workers_engaged,
            '$principal_employer_name',
            '$work_agreement_path',
            $state_id,
            $district_id,
            $tehsil_id,
            $village_id,
            '$application_number',
            NOW()
        )";

        if ($db->query($sql)) {
            $_SESSION['application_number'] = $application_number;
            $_SESSION['show_success_modal'] = true;
            header("Location: noc_reg.php");
            exit();
        } else {
            $_SESSION['error'] = "Database error: " . $db->error;
            header("Location: noc_reg.php");
            exit();
        }
    } else {
        $_SESSION['error'] = implode("<br>", $errors);
        header("Location: noc_reg.php");
        exit();
    }
  }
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
    body { background-color: #d6e1ef;font-family: Arial, sans-serif;transition: all 0.3s ease;} 
    .navbar { background-color: rgb(155, 205, 255);color: white;padding: 10px;transition: all 0.3s ease;}
    .nav-logo {  height: 150px; width: 170px; margin-right: 50px;}
    .nav-logo1 {  height: 150px;width: 250px;margin-right: 1px;}
    h1, h2 { color: navy;margin: 0;font-size: 3rem;text-align: justified;}
    h2 {font-size: 2rem;}
    h3 {  text-align: center;margin: 20px 0;color: rgb(10, 38, 66);}
    .form-container {  max-width: 900px; margin: 30px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 8px 20px rgba(0,0,0,0.1);}
    .form-header {background-color: rgb(0, 141, 187);color: #00008B;padding: 15px;border-radius: 8px 8px 0 0;text-align: center;  font-size: 1.8rem;font-weight: bold;margin: -30px -30px 30px -30px;border-bottom: 3px solid #00008B;}
    .form-group {margin-bottom: 20px;position: relative;}
    .form-group label {  font-weight: bold;margin-bottom: 8px;display: block;}
    .form-group .required {  color: #dc3545;margin-left: 5px;}
    .form-control {width: 100%;padding: 12px;border: 1px solid #d1d5db;border-radius: 8px;font-size: 1rem;}
    .form-control:focus {border-color: #60a5fa;box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.3);}
    .submit-button {background-color: rgb(0, 64, 147);color: #fff;padding: 14px 30px;border: none;border-radius: 8px;font-size: 1.1rem;font-weight: bold;cursor: pointer;transition: all 0.3s ease;}
    .submit-button:hover { background-color: rgb(11, 88, 64);transform: translateY(-2px);}
    .card-section {background-color: #f9fafb;border: 1px solid #e5e7eb;border-radius: 8px;padding: 20px;margin-top: 25px;}
    .card-section-title {font-size: 1.3rem;font-weight: bold;color: #00008B;margin-bottom: 15px;border-bottom: 2px solid #ADD8E6;padding-bottom: 8px;}
    /* Error styles */
    .error-message {color: #dc3545;font-size: 0.875rem;margin-top: 5px;display: block;
    }
    .is-invalid {
        border-color: #dc3545 !important;
    }
    .invalid-feedback {display: none;color: #dc3545;font-size: 0.875rem;margin-top: 0.25rem;
    }
    .was-validated .form-control:invalid ~ .invalid-feedback,
    .was-validated .form-control:invalid ~ .invalid-feedback,
    .form-control.is-invalid ~ .invalid-feedback {
        display: block;
    }
    /* Theme styles */
    .theme-default {background-color: #d6e1ef;color: #000000;}
    .theme-default .navbar {background-color: rgb(155, 205, 255) !important;color: white;}
    .theme-default .header-bar {background-color: #1c1f22 !important;color: white !important;}
    .theme-dark .btn-primary { background-color: #333 !important;color: #fff !important;}
    .theme-high-contrast {background-color: #000000; color: #ffff00;}
    .theme-high-contrast .navbar,
    .theme-high-contrast .header-bar,
    .theme-high-contrast footer {background-color: #000000 !important;color: #ffff00 !important;border: 1px solid #ffff00;}
    .theme-high-contrast .form-container,
    .theme-high-contrast .card-section,
    .theme-high-contrast .form-header,
    .theme-high-contrast .form-control {background-color: #000000 !important;color: #ffff00 !important;border: 1px solid #ffff00;}
    .theme-high-contrast h1,
    .theme-high-contrast h2,
    .theme-high-contrast h3,
    .theme-high-contrast .form-label,
    .theme-high-contrast {color: #ffff00 !important;}
    .theme-black-grey {background-color: #000000;color: #e0e0e0;border-color:1px solidrgb(169, 169, 169) }
    .theme-black-grey h1,
    .theme-black-grey h2,
    .theme-black-grey h3,
    .theme-black-grey .form-label,
    .theme-black-grey {color:rgb(255, 255, 255) !important;}
    .theme-black-grey .navbar,
    .theme-black-grey .header-bar,
    .theme-black-grey footer {background-color: #222222 !important;color: #ffffff !important;border-bottom: 2px solid #555555;}  
    .theme-black-grey .form-container,
    .theme-black-grey .card-section,
    .theme-black-grey .form-header,
    .theme-black-grey .form-control {background-color: #222222 !important;color:rgb(255, 255, 255) !important;border: 1px solid rgb(255, 253, 253) !important ;}
    .theme-black-grey{background-color:rgb(8, 8, 8) !important;color: #000 !important;}
    .accessibility-bar {  background-color: #343a40;color: white;padding: 8px 0;transition: all 0.3s ease;}
    .theme-high-contrast .accessibility-bar {background-color: #000 !important;color: #ffff00 !important;}
    .btn-font {background-color: rgb(3, 48, 88);color: white;border: none;border-radius: 3px;width: 30px;height: 30px;margin-right: 5px;cursor: pointer;}
    .theme-high-contrast .btn-font {background-color: #ffff00 !important;color: #000 !important;}
    .theme-btn {width: 30px;height: 30px;border: 4px solid;margin-left: 5px;display: inline-block;cursor: pointer;}    
    .header-bar {background-color: #1c1f22;color: white;padding: 10px 20px;transition: all 0.3s ease;}
    .header-bar .title {  margin: 0 auto;font-size: 1.3rem;font-weight: bold;}
    /* Success Modal Styles */
    .modal-success-icon {font-size: 5rem;color: #28a745;margin-bottom: 1rem;}
    .success-modal-body { padding: 2rem; text-align: center;}
    .success-modal-footer {justify-content: center;border-top: none;padding-bottom: 2rem;}
        @media (max-width: 768px) {
      h1, h2 { font-size: 1.5rem;text-align: center;color: #202059;}
      .nav-logo {height: 100px;width: 120px;margin-right: 20px;}
      .nav-logo1 { height: 100px;width: 180px;}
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
    <img src="National_Emblem_India.png" alt="Emblem" class="nav-logo" />
    <div class="d-flex align-items-center">
      <div class="text-center">
        <h1><b>LABOUR DEPARTMENT</b></h1>
        <h2><b>A&N ADMINISTRATION</b></h2>
      </div>
    </div>
    <div>
      <img src="logo1.jpg" alt="Logo" class="nav-logo1" />
    </div>
  </div>

  <!-- ONLINE SERVICES HEADER BAR -->
  <div class="header-bar d-flex justify-content-between align-items-center">
    <div class="title">NO OBJECTION CERTIFICATE PORTAL</div>
    <a href="index.php" class="btn btn-primary">Home</a>
  </div>
  <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
        <?php echo $_SESSION['error']; 
        unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

  <!-- Main Form Content -->
  <div class="container my-5">
    <div class="form-container">
      <div class="form-header">
        APPLICATION FORM
      </div>
      <form id="nocForm" action="noc_reg.php" method="POST" enctype="multipart/form-data" novalidate>
        <div class="card-section">
          <h3>Work Detail</h3>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="work_name">Name Of Work <span class="required">*</span></label>
                <input type="text" id="work_name" name="work_name" class="form-control" required>
                <div class="invalid-feedback">Please provide a name for the work.</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="work_address">Work Place Address <span class="required">*</span></label>
                <input type="text" id="work_address" name="work_address" class="form-control" required>
                <div class="invalid-feedback">Please provide the work address.</div>
              </div>
            </div>
          </div>  
            <!-- Location fields -->
                    <div class="mb-3">
                        <label for="state"><b>State:</b></label>
                        <select id="state" name="state_id" class="form-control" required>
                            <option value="">Select State</option>
                            <?php while ($state = $states->fetch_assoc()): ?>
                                <option value="<?= $state['id'] ?>"><?= $state['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                        <div class="invalid-feedback">Please select a state.</div>
                    </div>

                    <div class="mb-3">
                        <label for="district"><b>District:</b></label>
                        <select id="district" name="district_id" class="form-control" required disabled>
                            <option value="">Select District</option>
                        </select>
                        <div class="invalid-feedback">Please select a district.</div>
                    </div>

                    <div class="mb-3">
                        <label for="tehsil"><b>Tehsil:</b></label>
                        <select id="tehsil" name="tehsil_id" class="form-control" required disabled>
                            <option value="">Select Tehsil</option>
                        </select>
                        <div class="invalid-feedback">Please select a tehsil.</div>
                    </div>

                    <div class="mb-3">
                        <label for="village"><b>Village:</b></label>
                        <select id="village" name="village_id" class="form-control" required disabled>
                            <option value="">Select Village</option>
                        </select>
                        <div class="invalid-feedback">Please select a village.</div>
                    </div>        
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="postal_code">Postal Code <span class="required">*</span></label>
                          <input type="text" id="postal_code" name="postal_code" class="form-control" pattern="\d{6}" title="Please enter a 6-digit postal code" required>
                          <div class="invalid-feedback">Please enter a valid 6-digit postal code.</div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="award_agreement_no">Work Agreement No <span class="required">*</span></label>
                          <input type="text" id="award_agreement_no" name="award_agreement_no" class="form-control" required>
                          <div class="invalid-feedback">Please provide the work agreement number.</div>
                        </div>
                      </div>
                    </div>
                
                <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="date_award_of_work">Date Award Of Work <span class="required">*</span></label>
                        <input type="date" class="form-control" id="date_award_of_work" name="date_award_of_work" required>
                        <div class="invalid-feedback">Please select the award date.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="date_completion_of_work">Date Of Completion Of Work <span class="required">*</span></label>
                        <input type="date" class="form-control" id="date_completion_of_work" name="date_completion_of_work" disabled required>
                        <div class="invalid-feedback">Please select the completion date (must be after award date).</div>
                    </div>
                </div>
            </div>
                            
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="number_of_workers_engaged">Number Of Worker Engaged <span class="required">*</span></label>
                      <input type="number" id="number_of_workers_engaged" name="number_of_workers_engaged" class="form-control" min="1" required>
                      <div class="invalid-feedback">Please enter a valid number (minimum 1).</div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="principal_employer_name">Name Of Principal Employer <span class="required">*</span></label>
                      <input type="text" id="principal_employer_name" name="principal_employer_name" class="form-control" required>
                      <div class="invalid-feedback">Please provide the principal employer's name.</div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                    <label for="work_agreement_file">Upload Work Agreement (PDF, max 5MB) <span class="required">*</span></label>
                    <input type="file" id="work_agreement_file" name="work_agreement_file" class="form-control" accept=".pdf" required>
                    <div class="invalid-feedback">Please upload a PDF file (max 5MB).</div>
                    <small class="text-muted">Max file size: 5MB</small>
                </div>
                
                <div class="text-center mt-4">
                  <button type="submit" class="submit-button">Submit</button>
                </div>
            </form>
          </div>
        </div>
        <!-- Success Modal -->
          <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="successModalLabel">Success!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-check-circle text-success mb-3" style="font-size: 4rem;"></i>
                    <h4>Application Submitted Successfully!</h4>
                    <?php if (isset($_SESSION['application_number'])): ?>
                        <div class="alert alert-info mt-3">
                            <strong>Application Number:</strong><br>
                            <span class="h4"><?php echo htmlspecialchars($_SESSION['application_number']); ?></span>
                            <button class="btn btn-sm btn-outline-secondary mt-2" onclick="copyToClipboard('<?php echo htmlspecialchars($_SESSION['application_number']); ?>')">
                                <i class="fas fa-copy me-1"></i> Copy
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="modal-footer">
                <a href="dashboard.php" class="btn btn-outline-success">Go to Dashboard</a>
            </div>
        </div>
    </div>
</div>
  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-4 mt-5">
      <p class="mb-1">© 2025 All rights reserved, Contents Owned by Labour Department, A&N Administration</p>
      <p class="mb-1">
        Designed & Developed By : National Informatics Centre
      </p>
      <p class="mb-0">
        Supports:
        <i class="fab fa-firefox-browser"></i> Firefox 24.0+
        &nbsp;&nbsp;
        <i class="fab fa-chrome"></i> Google Chrome 35.0+
        &nbsp;&nbsp;
        <i class="fab fa-safari"></i> Safari 6.0+
      </p>
  </footer>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // Font size adjustment
        document.getElementById('btn-increase').addEventListener('click', function() {
            document.body.classList.add('font-large');
            document.body.classList.remove('font-small');
        });
        
        document.getElementById('btn-orig').addEventListener('click', function() {
            document.body.classList.remove('font-large', 'font-small');
        });
        
        document.getElementById('btn-decrease').addEventListener('click', function() {
            document.body.classList.add('font-small');
            document.body.classList.remove('font-large');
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

    // State → District
    document.getElementById('state').addEventListener('change', async function() {
        const stateId = this.value;
        const districtSelect = document.getElementById('district');
        
        districtSelect.innerHTML = '<option value="">Select District</option>';
        districtSelect.disabled = !stateId;

        if (stateId) {
            const data = await fetchData(`get_locations.php?type=districts&state_id=${stateId}`);
            data.forEach(d => {
                districtSelect.innerHTML += `<option value="${d.id}">${d.name}</option>`;
            });
        }
        // Reset child dropdowns
        document.getElementById('tehsil').innerHTML = '<option value="">Select Tehsil</option>';
        document.getElementById('tehsil').disabled = true;
        document.getElementById('village').innerHTML = '<option value="">Select Village</option>';
        document.getElementById('village').disabled = true;
    });

    // District → Tehsil
    document.getElementById('district').addEventListener('change', async function() {
        const districtId = this.value;
        const tehsilSelect = document.getElementById('tehsil');
        
        tehsilSelect.innerHTML = '<option value="">Select Tehsil</option>';
        tehsilSelect.disabled = !districtId;

        if (districtId) {
            const data = await fetchData(`get_locations.php?type=tehsils&district_id=${districtId}`);
            data.forEach(t => {
                tehsilSelect.innerHTML += `<option value="${t.id}">${t.name}</option>`;
            });
        }

        // Reset village dropdown
        document.getElementById('village').innerHTML = '<option value="">Select Village</option>';
        document.getElementById('village').disabled = true;
    });

    // Tehsil → Village
    document.getElementById('tehsil').addEventListener('change', async function() {
        const tehsilId = this.value;
        const villageSelect = document.getElementById('village');
        
        villageSelect.innerHTML = '<option value="">Select Village</option>';
        villageSelect.disabled = !tehsilId;

        if (tehsilId) {
            const data = await fetchData(`get_locations.php?type=villages&tehsil_id=${tehsilId}`);
            data.forEach(v => {
                villageSelect.innerHTML += `<option value="${v.id}">${v.name}</option>`;
            });
        }
    });

    // Date validation
    document.getElementById('date_award_of_work').addEventListener('change', function() {
        const awardDate = this.value;
        const completionInput = document.getElementById('date_completion_of_work');
        
        if (awardDate) {
            completionInput.disabled = false;
            // Set min date to day after award date
            const minDate = new Date(awardDate);
            minDate.setDate(minDate.getDate() + 1);
            completionInput.min = minDate.toISOString().split('T')[0];
        } else {
            completionInput.disabled = true;
            completionInput.value = '';
        }
    });

    // Reusable fetch function
    async function fetchData(url) {
        try {
            const response = await fetch(url);
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            return await response.json();
        } catch (error) {
            console.error('Fetch error:', error);
            alert('Failed to load data. Please try again.');
            return [];
        }
    }

    // Enhanced form validation
    const form = document.getElementById('nocForm');
    
    // Validate fields on blur
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', () => {
            validateField(input);
        });
    });
    
    // File input validation
    document.getElementById('work_agreement_file').addEventListener('change', function() {
        validateFileInput(this);
    });
    
    // Form submission validation
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Validate all fields
        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
        // Validate file input
        if (!validateFileInput(document.getElementById('work_agreement_file'))) {
            isValid = false;
        }
        
        // Validate date relationship
        const awardDate = new Date(document.getElementById('date_award_of_work').value);
        const completionDate = new Date(document.getElementById('date_completion_of_work').value);
        
        if (completionDate <= awardDate) {
            const completionField = document.getElementById('date_completion_of_work');
            completionField.classList.add('is-invalid');
            completionField.nextElementSibling.textContent = 'Completion date must be after award date';
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            const firstError = document.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } else {
            // Show loading state
            const submitButton = form.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';
        }
    });
    
    function validateField(field) {
        // Skip validation for disabled fields
        if (field.disabled) return true;
        
        // Reset validation state
        field.classList.remove('is-invalid');
        
        // Check required fields
        if (field.required && !field.value.trim()) {
            field.classList.add('is-invalid');
            return false;
        }
        
        // Special validation for specific fields
        if (field.id === 'postal_code' && !/^\d{6}$/.test(field.value)) {
            field.classList.add('is-invalid');
            return false;
        }
        
        if (field.id === 'number_of_workers_engaged' && parseInt(field.value) < 1) {
            field.classList.add('is-invalid');
            return false;
        }
        
        return true;
    }
    
    function validateFileInput(fileInput) {
        fileInput.classList.remove('is-invalid');
        
        if (!fileInput.files || fileInput.files.length === 0) {
            fileInput.classList.add('is-invalid');
            return false;
        }
        
        const file = fileInput.files[0];
        if (file.size > 5 * 1024 * 1024) {
            fileInput.classList.add('is-invalid');
            fileInput.nextElementSibling.textContent = 'File size must be less than 5MB';
            return false;
        }
        
        if (file.type !== 'application/pdf') {
            fileInput.classList.add('is-invalid');
            fileInput.nextElementSibling.textContent = 'File must be a PDF';
            return false;
        }
        
        return true;
    }
   document.addEventListener('DOMContentLoaded', function() {
    <?php if (isset($_SESSION['show_success_modal']) && $_SESSION['show_success_modal']): ?>
        // Initialize and show modal
        var successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();
        
        // Clear the session flag
        <?php unset($_SESSION['show_success_modal']); ?>
        
        // Clear the form
        document.getElementById('nocForm').reset();
    <?php endif; ?>
});
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Copied to clipboard: ' + text);
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        // Fallback for older browsers
        var textarea = document.createElement('textarea');
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        try {
            document.execCommand('copy');
            alert('Copied to clipboard: ' + text);
        } catch (err) {
            console.error('Fallback copy failed: ', err);
        }
        document.body.removeChild(textarea);
    });
}
  </script>
</body>
</html>