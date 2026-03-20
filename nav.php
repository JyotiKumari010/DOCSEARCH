<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= $pageTitle ?? 'FindADoc' ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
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
      background-image:
        url('https://img.icons8.com/ios-filled/50/3fbf3f/stethoscope.png'),
        url('https://img.icons8.com/ios-filled/50/3fbf3f/heartbeat.png'),
        url('https://img.icons8.com/ios-filled/50/3fbf3f/first-aid-kit.png'),
        url('https://img.icons8.com/ios-filled/50/3fbf3f/pill.png');
      background-repeat: repeat;
      background-size: 80px 80px;
      opacity: 0.05;
      z-index: 0;
    }
    nav.navbar {
      background-color: #2f7a2f !important;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 1050;
      padding: 0.5rem 1rem;
    }
    .navbar-brand {
      font-weight: 700;
      font-size: 1.8rem;
      color: #a3d9a5 !important;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      text-decoration: none;
    }
    .navbar-nav {
      align-items: center;
      justify-content: flex-end;
      gap: 1rem;
      font-weight: 600;
    }
    .nav-link {
      color: white !important;
      display: flex;
      align-items: center;
      gap: 0.3rem;
      font-size: 1rem;
      padding: 0.5rem 0.75rem;
      border-radius: 0.25rem;
      transition: color 0.3s ease;
      text-decoration: none;
    }
    .nav-link:hover,
    .nav-link:focus {
      color: #a3d9a5 !important;
      text-decoration: none;
    }
    .nav-link i {
      font-size: 1.2rem;
      color: white;
      transition: color 0.3s ease;
    }
    .nav-link:hover i,
    .nav-link:focus i {
      color: #a3d9a5;
    }
    .btn-signup {
      color: white !important;
      border: 2px solid white;
      padding: 0.375rem 1rem;
      border-radius: 0.25rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.4rem;
      transition: background-color 0.3s ease, color 0.3s ease;
      background: transparent;
      text-decoration: none;
    }
    .btn-signup:hover,
    .btn-signup:focus {
      background-color: white !important;
      color: #2f7a2f !important;
      text-decoration: none;
    }
    .btn-signup i {
      font-size: 1.2rem;
      color: inherit;
    }
    .navbar-toggler {
      border-color: white;
    }
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='%23ffffff' stroke-width='3' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="fas fa-user-md"></i> FindADoc</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link<?= $active==='Home'?' active':''?>" href="index.php"><i class="fas fa-house"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link<?= $active==='HowItWorks'?' active':''?>" href="how-it-works.php"><i class="fas fa-gear"></i> How It Works</a></li>
        <li class="nav-item"><a class="nav-link<?= $active==='Contact'?' active':''?>" href="contact.php"><i class="fas fa-envelope-open-text"></i> Contact</a></li>

        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-right-to-bracket"></i> Login</a></li>
          <li class="nav-item"><a class="btn-signup btn ms-2" href="signup.php"><i class="fas fa-user-plus"></i> Sign Up</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
