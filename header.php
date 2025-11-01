<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle ?? "All Certification Simulators"; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Header -->
  <header class="header-container">
    <img src="images/soft (2).jpg" alt="Asoftware Logo">
    <h1>All Certification Simulators</h1>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
      <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Cisco Certifications</a>
              <ul class="dropdown-menu p-3">
                <li><a class="dropdown-item" href="cisco.php">Cisco Certifications Overview</a></li>
                <li><a class="dropdown-item" href="https://www.tutorialsweb.com/CertNotes/Cisco-cert/CCNA/ccnacert.htm">CCNA Certification</a></li>
                <li><a class="dropdown-item" href="https://www.tutorialsweb.com/CertNotes/Cisco-cert/CCNP/ccnpcert.htm">CCNP Certification</a></li>
              </ul>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">CompTIA</a>
              <ul class="dropdown-menu p-3">
                <li><a class="dropdown-item" href="#">A+</a></li>
                <li><a class="dropdown-item" href="#">Network+</a></li>
                <li><a class="dropdown-item" href="#">Security+</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
