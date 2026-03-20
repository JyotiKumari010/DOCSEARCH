<?php 
include 'connection.php'; 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>FindADoc | Home</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
     body {
      font-family: 'Poppins', sans-serif;
      background: #e6f2e6;
      overflow-x: hidden;
      position: relative;
      min-height: 100vh;
      padding-bottom: 100px;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      pointer-events: none;
      background-image: url('https://img.icons8.com/ios-filled/50/3fbf3f/stethoscope.png'),
                        url('https://img.icons8.com/ios-filled/50/3fbf3f/heartbeat.png'),
                        url('https://img.icons8.com/ios-filled/50/3fbf3f/first-aid-kit.png'),
                        url('https://img.icons8.com/ios-filled/50/3fbf3f/pill.png');
      background-repeat: repeat;
      background-size: 80px 80px;
      opacity: 0.05;
      z-index: 0;
    }

    #loader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: linear-gradient(135deg, #2f7a2f, #3fbf3f);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 2000;
      flex-direction: column;
      gap: 20px;
      color: #a3d9a5;
      font-weight: 700;
      font-size: 1.5rem;
      user-select: none;
    }

    .loader-dots span {
      display: inline-block;
      width: 16px;
      height: 16px;
      margin: 0 6px;
      background-color: #a3d9a5;
      border-radius: 50%;
      animation: bounce 1.4s infinite ease-in-out both;
    }

    .loader-dots span:nth-child(1) { animation-delay: -0.32s; }
    .loader-dots span:nth-child(2) { animation-delay: -0.16s; }

    @keyframes bounce {
      0%, 80%, 100% { transform: scale(0); }
      40% { transform: scale(1); }
    }

    .spinner-circle {
      width: 80px;
      height: 80px;
      border: 6px solid #a3d9a5;
      border-top-color: #145214;
      border-radius: 50%;
      animation: spin 1.2s linear infinite;
      box-shadow: 0 0 15px #3fbf3f;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    nav.navbar {
      background-color: #2f7a2f !important;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 1050;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.8rem;
      color: #a3d9a5 !important;
      text-decoration: none;
    }

    .navbar-nav {
      align-items: center;
      gap: 1rem;
      font-weight: 600;
    }

    .nav-link {
      color: white !important;
      font-size: 1rem;
    }

    .nav-link:hover {
      color: #a3d9a5 !important;
    }

    .btn-signup {
      color: white !important;
      border: 2px solid white;
      padding: 0.375rem 1rem;
      border-radius: 0.25rem;
      font-weight: 600;
      background: transparent;
    }

    .btn-signup:hover {
      background-color: white !important;
      color: #2f7a2f !important;
    }

    .hero {
      padding: 60px 15px;
      position: relative;
      z-index: 1;
    }

    .hero-left h1 {
      font-size: 2.75rem;
      color: #145214;
      font-weight: 700;
      margin-bottom: 1rem;
    }

    .hero-left p {
      font-size: 1.125rem;
      margin-bottom: 2rem;
      color: #2f7a2f;
    }

    .form-select,
    .btn-search {
      border-radius: 0.5rem;
      padding: 0.75rem 1rem;
      font-size: 1rem;
      border: 1px solid #a3cfa3;
    }

    .btn-search {
      background-color: #3fbf3f;
      color: white;
      border: none;
      transition: background-color 0.3s ease;
      font-weight: 600;
      width: 100%;
    }

    .btn-search:hover {
      background-color: #2f7a2f;
    }

    .hero-right {
      text-align: center;
      max-width: 600px;
    }

    .doctor-illustration {
      width: 100%;
      max-width: 500px;
      animation: float 4s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-15px); }
    }

    .specialties {
      margin-top: 3rem;
      display: flex;
      justify-content: center;
      gap: 2.5rem;
      flex-wrap: wrap;
    }

    .specialty {
      text-align: center;
      color: #2f7a2f;
    }

    .specialty i {
      font-size: 2.8rem;
      background: #d7e9d7;
      padding: 15px;
      border-radius: 50%;
    }

    .specialty span {
      display: block;
      margin-top: 0.5rem;
      font-weight: 600;
    }

    @media (min-width: 768px) {
      .search-row {
        display: flex;
        gap: 1rem;
      }
    }
  </style>
</head>

<body>
  <div id="loader">
    <div class="spinner-circle"></div>
    <div class="loader-dots"><span></span><span></span><span></span></div>
    Loading FindADoc...
  </div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="#"><i class="fas fa-user-md"></i> FindADoc</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="how-it-works.php">How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <?php if (isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <li class="nav-item"><a class="btn-signup" href="signup.php">Sign Up</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero container d-flex flex-column flex-lg-row align-items-center gap-5 my-5">
    <div class="hero-left flex-fill">
      <h1>Find Trusted Doctors Near You</h1>
      <p>Search by specialty and city to connect with top medical experts.</p>

      <form action="search.php" method="GET" class="mb-4">
        <div class="search-row">
          <div class="flex-fill mb-3 mb-md-0">
            <select class="form-select" name="speciality" required>
              <option value="" disabled selected>-- Select Speciality --</option>
              <?php
              $speciality_query = "SELECT DISTINCT speciality FROM doctors WHERE speciality IS NOT NULL AND speciality != '' ORDER BY speciality";
              $speciality_result = mysqli_query($conn, $speciality_query);
              while ($row = mysqli_fetch_assoc($speciality_result)) {
                  echo "<option value='" . htmlspecialchars($row['speciality']) . "'>" . htmlspecialchars($row['speciality']) . "</option>";
              }
              ?>
            </select>
          </div>
          <div class="flex-fill">
            <select class="form-select" name="city" required>
              <option value="" disabled selected>-- Select City --</option>
              <?php
              $city_query = "SELECT DISTINCT city FROM doctors WHERE city IS NOT NULL AND city != '' ORDER BY city";
              $city_result = mysqli_query($conn, $city_query);
              while ($row = mysqli_fetch_assoc($city_result)) {
                  echo "<option value='" . htmlspecialchars($row['city']) . "'>" . htmlspecialchars($row['city']) . "</option>";
              }
              ?>
            </select>
          </div>
        </div>
        <div class="mt-3">
          <button type="submit" class="btn btn-search">Search Doctor</button>
        </div>
      </form>

      <div class="specialties">
        <div class="specialty"><i class="fas fa-heart-pulse"></i><span>Cardiology</span></div>
        <div class="specialty"><i class="fas fa-brain"></i><span>Neurology</span></div>
        <div class="specialty"><i class="fas fa-tooth"></i><span>Dentistry</span></div>
        <div class="specialty"><i class="fas fa-bone"></i><span>Orthopedic</span></div>
      </div>
    </div>

    <div class="hero-right">
      <svg class="doctor-illustration" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
        <title>Doctor Illustration</title>
        <path fill="#2f7a2f" d="M320 32c44.2 0 80 35.8 80 80v48H240v-48c0-44.2 35.8-80 80-80z"/>
        <circle fill="#a3d9a5" cx="320" cy="160" r="40"/>
        <path fill="#145214" d="M208 256h256v64H208z"/>
        <path fill="#3fbf3f" d="M192 320h256v128H192z"/>
        <circle fill="#145214" cx="320" cy="464" r="24"/>
        <path fill="#3fbf3f" d="M384 352c24 0 40-16 40-40s-16-40-40-40-40 16-40 40 16 40 40 40z"/>
      </svg>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    window.addEventListener('load', () => {
      const loader = document.getElementById('loader');
      if (loader) {
        loader.style.opacity = '0';
        loader.style.pointerEvents = 'none';
        setTimeout(() => loader.remove(), 600);
      }
    });
  </script>
</body>
</html>
