<?php
session_start();
if(!isset($_SESSION['email'])){
    header("location: login.php");
    exit;
}
include('../includes/connect.php');
$email = $_SESSION['email'];
$sqlResult = "SELECT * From admin where email='$email'";
$resultResult = $conn->query($sqlResult);
$adminName = "Admin Dashboard";
$adminInfo = null;
if($resultResult && $resultResult->num_rows > 0) {
    $adminInfo = $resultResult->fetch_assoc();
    $adminName = $adminInfo['fullName'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/css/admin.css?v=<?php echo time(); ?>">
  <title>Modern Admin Dashboard</title>
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <button class="menu-btn" onclick="toggleMenu()">☰ Menu</button>
    <h1><?php echo htmlspecialchars($adminName); ?></h1>
  </div>

  <!-- Overlay -->
  <div class="overlay" id="overlay" onclick="toggleMenu()"></div>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <button onclick="showSection('profile')" id="btn-profile" class="active">Profile</button>
    <button onclick="showSection('student-info')" id="btn-student-info">Student Information</button>
    <button onclick="showSection('school-info')" id="btn-school-info">School Information</button>
    <button onclick="showSection('student-result')" id="btn-student-result">Student Result</button>
    <div class="dropdown">
      <button class="dropdown-btn" onclick="toggleDropdown(this)">Tables ▼</button>
      <div class="dropdown-container">
        <button onclick="showSection('table-view')" id="btn-table-view">Student Table</button>
        <button onclick="showSection('school-table-view')" id="btn-school-table-view">School Table</button>
      </div>
    </div>
    <button onclick="window.location.href='logout.php'" style="margin-top: 20px; color: #dc3545; border: 1px solid #dc3545;">Logout</button>
  </div>

  <!-- Main Content -->
  <div class="content" id="content">
    
    <!-- Profile Section -->
    <div id="profile" class="dashboard-section active">
      <div class="modern-card">
        <h2>Admin Profile</h2>
        <?php
            if($adminInfo) {
                echo "<div style='margin-bottom:15px;'><strong style='color:#007bff;'>Full Name:</strong> " . htmlspecialchars($adminInfo['fullName']) . "</div>";
                echo "<div><strong style='color:#007bff;'>Email:</strong> " . htmlspecialchars($adminInfo['email']) . "</div>";
            } else {
                echo "<div>No profile info found. Email: " . htmlspecialchars($email) . "</div>";
            }
        ?>
      </div>
    </div>

    <!-- Student Info Section -->
    <div id="student-info" class="dashboard-section">
      <div class="modern-card">
        <form action="../includes/insert.php" method="post" enctype="multipart/form-data">
            <h2>Student Information</h2>
            <div class="input-group">
                <input type="text" name="admissionNo" id="admissionNo" placeholder="Admission Number" required>
            </div>
            <div class="input-group">
                <input type="text" name="firstName" id="firstName" placeholder="First Name" required>
            </div>
            <div class="input-group">
                <input type="text" name="middleName" id="middleName" placeholder="Middle Name" required>
            </div>
            <div class="input-group">
                <input type="text" name="lastName" id="lastName" placeholder="Last Name" required>
            </div>
            <div class="input-group">
                <select name="sex" required>
                    <option value="">Select Sex...</option>
                    <option value="M">Male</option>
                    <option value="F">Female</option>
                </select>            
            </div> 
            <div class="input-group">
                <input type="number" name="age" id="age" placeholder="Age" required>
            </div>
            <div class="input-group">
                <select name="stream" required>
                    <option value="">Select Stream...</option>
                    <option value="Natural SC.">Natural Sc.</option>
                    <option value="Social Sc.">Social Sc.</option>
                </select>            
            </div> 
            <div class="input-group">
                <input type="text" name="schoolCode" id="schoolCode" placeholder="School Code" required>
            </div>
            <div class="input-group">
                <label for="image">Upload Student Image</label>
                <input type="file" name="image" id="image" required>
            </div>
            <div class="input-group">
                <input type="submit" name="student" id="student" value="Insert Student" class="btn">
            </div>           
        </form>
      </div>
    </div>

    <!-- School Info Section -->
    <div id="school-info" class="dashboard-section">
      <div class="modern-card">
        <form action="../includes/insert.php" method="post">
            <h2>School Information</h2>
            <div class="input-group">
                <input type="text" name="schoolCode" id="schoolCode_school" placeholder="School Code" required>
            </div>
            <div class="input-group">
                <input type="text" name="schoolName" id="schoolName" placeholder="School Name" required>
            </div>
            <div class="input-group">
                <input type="text" name="city" id="city" placeholder="City" required>
            </div>
            <div class="input-group">
                <input type="text" name="state" id="state" placeholder="State" required>
            </div>
            <div class="input-group">
                <input type="submit" name="school" id="school" value="Insert School" class="btn">
            </div>
        </form>
      </div>
    </div>

    <!-- Student Result Section -->
    <div id="student-result" class="dashboard-section">
      <div class="modern-card">
        <form action="../includes/insert.php" method="post" >
            <h2>Student Result</h2>
            <div class="input-group">
                <input type="text" name="admissionNo" id="admissionNo_res" placeholder="Admission Number" required>
            </div>
            <div class="input-group">
                <input type="number" name="biology" id="biology" placeholder="Biology" required>
            </div>
            <div class="input-group">
                <input type="number" name="english" id="english" placeholder="English" required>
            </div>
            <div class="input-group">
                <input type="number" name="math" id="math" placeholder="Mathematics" required>
            </div>
            <div class="input-group">
                <input type="number" name="chemistry" id="chemistry" placeholder="Chemistry" required>
            </div>
            <div class="input-group">
                <input type="number" name="physics" id="physics" placeholder="Physics" required>
            </div>
            <div class="input-group">
                <input type="number" name="sat" id="sat" placeholder="SAT" required>
            </div>
            <div class="input-group">
                <input type="submit" name="result" id="result" value="Insert Result" class="btn">
            </div>
        </form>
      </div>
    </div>

    <!-- Table Section -->
    <div id="table-view" class="dashboard-section">
      <div class="modern-table-container">
        <h2 style="margin-top:0; color:#333; margin-bottom: 20px;">Registered Students</h2>
        <div style="display: flex; gap: 10px; margin-bottom: 20px;">
          <input type="text" id="searchStudent" onkeyup="filterTable('searchStudent', 'studentTable')" placeholder="Search Students by any field..." style="flex: 1; padding: 10px; border-radius: 8px; border: 1px solid #ccc; font-size: 14px;">
          <select id="sortStudent" onchange="sortStudentTable()" style="padding: 10px; border-radius: 8px; border: 1px solid #ccc; font-size: 14px; min-width: 150px;">
            <option value="">Sort By...</option>
            <option value="name_asc">Name (A-Z)</option>
            <option value="name_desc">Name (Z-A)</option>
            <option value="result_asc">Result (Low to High)</option>
            <option value="result_desc">Result (High to Low)</option>
          </select>
        </div>
        <?php
        $result = $conn->query("SELECT student.*, (result.english + result.math + result.biology + result.chemistry + result.physics + result.sat) as total_result FROM student LEFT JOIN result ON student.admissionNo = result.admissionNo");
        if($result && $result->num_rows > 0) {
            echo "<table id='studentTable'>";
            echo "<tr><th>Admission No</th><th>First Name</th><th>Middle Name</th><th>Last Name</th><th>Sex</th><th>Age</th><th>Stream</th><th>School Code</th><th>Image</th><th>Total Result</th></tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['admissionNo']) . "</td>";
                echo "<td>" . htmlspecialchars($row['firstName']) . "</td>";
                echo "<td>" . htmlspecialchars($row['middleName']) . "</td>";
                echo "<td>" . htmlspecialchars($row['lastName']) . "</td>";
                echo "<td>" . htmlspecialchars($row['sex']) . "</td>";
                echo "<td>" . htmlspecialchars($row['age']) . "</td>";
                echo "<td>" . htmlspecialchars($row['stream']) . "</td>";
                echo "<td>" . htmlspecialchars($row['schoolCode']) . "</td>";
                echo "<td>" . htmlspecialchars($row['image']) . "</td>";
                echo "<td>" . htmlspecialchars($row['total_result'] ?? 'N/A') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No students found.</p>";
        }
        ?>
      </div>
    </div>

    <!-- School Table Section -->
    <div id="school-table-view" class="dashboard-section">
      <div class="modern-table-container">
        <h2 style="margin-top:0; color:#333; margin-bottom: 20px;">Registered Schools</h2>
        <input type="text" id="searchSchool" onkeyup="filterTable('searchSchool', 'schoolTable')" placeholder="Search Schools by any field..." style="margin-bottom: 20px; width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ccc; font-size: 14px;">
        <?php
        $resultSchool = $conn->query("SELECT * FROM school ORDER BY schoolName ASC");
        if($resultSchool && $resultSchool->num_rows > 0) {
            echo "<table id='schoolTable'>";
            echo "<tr><th>School Code</th><th>School Name</th><th>City</th><th>State</th></tr>";
            while($rowS = $resultSchool->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($rowS['schoolCode']) . "</td>";
                echo "<td>" . htmlspecialchars($rowS['schoolName']) . "</td>";
                echo "<td>" . htmlspecialchars($rowS['city']) . "</td>";
                echo "<td>" . htmlspecialchars($rowS['state']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No schools found.</p>";
        }
        ?>
      </div>
    </div>

    <div class="site-footer">
        &copy; <?php echo date("Y"); ?> Yeroman Diriba. All rights reserved. | Contact: <a href="mailto:yeritti2017@gmail.com">yeritti2017@gmail.com</a>
    </div>
  </div>

  <script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const sections = document.querySelectorAll('.dashboard-section');
    const buttons = document.querySelectorAll('.sidebar button:not(.dropdown-btn)');

    function toggleMenu() {
      sidebar.classList.toggle('open');
      overlay.classList.toggle('show');
    }

    function showSection(sectionId) {
      // Hide all sections
      sections.forEach(sec => sec.classList.remove('active'));
      
      // Show targeted section
      document.getElementById(sectionId).classList.add('active');
      
      // Update active button state
      buttons.forEach(btn => btn.classList.remove('active'));
      const activeBtn = document.getElementById('btn-' + sectionId);
      if (activeBtn) activeBtn.classList.add('active');

      // Close sidebar on mobile
      if(window.innerWidth <= 768) {
        toggleMenu();
      }
    }

    function toggleDropdown(btn) {
      const container = btn.nextElementSibling;
      container.classList.toggle('show');
      btn.innerHTML = container.classList.contains('show') ? 'Tables ▲' : 'Tables ▼';
    }

    function filterTable(inputId, tableId) {
      let input = document.getElementById(inputId);
      let filter = input.value.toUpperCase();
      let table = document.getElementById(tableId);
      let tr = table.getElementsByTagName("tr");
      
      for (let i = 1; i < tr.length; i++) { // Skip header row
        let match = false;
        let tds = tr[i].getElementsByTagName("td");
        for (let j = 0; j < tds.length; j++) {
          if (tds[j]) {
            let txtValue = tds[j].textContent || tds[j].innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
              match = true;
              break;
            }
          }
        }
        if (match) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      }
    }

    function sortStudentTable() {
      let table = document.getElementById("studentTable");
      if(!table) return;
      let tbody = table.querySelector("tbody") || table;
      let rows = Array.from(tbody.querySelectorAll("tr:nth-child(n+2)")); // Skip header
      let sortOption = document.getElementById("sortStudent").value;

      rows.sort((a, b) => {
        let aName = (a.cells[1].innerText || "").toLowerCase(); // First Name
        let bName = (b.cells[1].innerText || "").toLowerCase(); // First Name
        let aResult = parseFloat(a.cells[9].innerText) || 0; // Total Result
        let bResult = parseFloat(b.cells[9].innerText) || 0; // Total Result

        switch (sortOption) {
          case "name_asc":
            return aName.localeCompare(bName);
          case "name_desc":
            return bName.localeCompare(aName);
          case "result_asc":
            return aResult - bResult;
          case "result_desc":
            return bResult - aResult;
          default:
            return 0;
        }
      });

      rows.forEach(row => tbody.appendChild(row));
    }
  </script>
</body>
</html>