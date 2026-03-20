<?php
// signup.php
include 'connection.php'; // your DB connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Basic validation
    if (!$name || !$email || !$password || !$confirm_password) {
        die('Please fill all fields.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Invalid email format.');
    }
    if ($password !== $confirm_password) {
        die('Passwords do not match.');
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        die('Email is already registered.');
    }
    $stmt->close();

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password_hash);
    if ($stmt->execute()) {
        // Registration successful, redirect to login page
        header("Location: login.php?registered=1");
        exit;
    } else {
        die('Error during registration. Please try again.');
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sign Up | FindADoc</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #3a8a34;
      background-image:
        linear-gradient(45deg, rgba(255, 255, 255, 0.15) 2px, transparent 2px),
        linear-gradient(-45deg, rgba(255, 255, 255, 0.15) 2px, transparent 2px);
      background-size: 80px 80px;
      animation: moveGrid 10s linear infinite;
      overflow: hidden;
      position: relative;
    }

    @keyframes moveGrid {
      0% {
        background-position: 0 0, 0 0;
      }
      100% {
        background-position: 80px 80px, 80px 80px;
      }
    }

    .signup-box {
      position: relative;
      background: #fff;
      padding: 40px 35px 50px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      width: 100%;
      max-width: 420px;
      animation: scaleIn 0.8s ease forwards;
      z-index: 1;
    }

    .signup-box h2 {
      text-align: center;
      margin-bottom: 35px;
      color: #2e7d32;
      font-weight: 600;
      font-size: 28px;
      letter-spacing: 1px;
    }

    form {
      width: 100%;
    }

    .input-group {
      position: relative;
      margin-bottom: 22px;
    }

    input {
      width: 100%;
      padding: 16px 45px 16px 40px;
      border: 1.8px solid #a5d6a7;
      border-radius: 10px;
      font-size: 16px;
      font-weight: 400;
      outline: none;
      transition: border-color 0.3s, box-shadow 0.3s;
      background: #fefefe;
    }

    input:focus {
      border-color: #4caf50;
      box-shadow: 0 0 10px #4caf5088;
      background: #fff;
    }

    label {
      position: absolute;
      top: 16px;
      left: 40px;
      color: #7cb342;
      font-size: 16px;
      pointer-events: none;
      transition: 0.3s ease all;
      font-weight: 400;
      user-select: none;
    }

    input:focus + label,
    input:not(:placeholder-shown) + label {
      top: -10px;
      font-size: 13px;
      color: #2e7d32;
      background: white;
      padding: 0 6px;
      left: 35px;
      font-weight: 600;
    }

    button {
      width: 100%;
      padding: 16px;
      background: linear-gradient(135deg, #4caf50, #2e7d32);
      color: white;
      border: none;
      font-size: 18px;
      border-radius: 10px;
      cursor: pointer;
      font-weight: 600;
      box-shadow: 0 5px 15px rgba(76, 175, 80, 0.6);
      transition: background 0.4s, box-shadow 0.3s;
    }

    button:hover {
      background: linear-gradient(135deg, #2e7d32, #145214);
      box-shadow: 0 8px 20px rgba(20, 82, 20, 0.8);
    }

    .bottom-text {
      text-align: center;
      margin-top: 22px;
      font-size: 15px;
      color: #555;
    }

    .bottom-text a {
      color: #2e7d32;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s;
    }

    .bottom-text a:hover {
      color: #145214;
      text-decoration: underline;
    }

    @keyframes scaleIn {
      from { transform: scale(0.9); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
  </style>
</head>
<body>

  <div class="signup-box" role="main" aria-label="Signup form">
    <h2>Create Your Account</h2>
    <form action="signup.php" method="POST" autocomplete="off" novalidate>
      <div class="input-group">
        <input type="text" id="name" name="name" placeholder=" " required autocomplete="name" />
        <label for="name">Full Name</label>
      </div>
      <div class="input-group">
        <input type="email" id="email" name="email" placeholder=" " required autocomplete="email" />
        <label for="email">Email</label>
      </div>
      <div class="input-group">
        <input type="password" id="password" name="password" placeholder=" " required autocomplete="new-password" />
        <label for="password">Password</label>
      </div>
      <div class="input-group">
        <input type="password" id="confirm_password" name="confirm_password" placeholder=" " required autocomplete="new-password" />
        <label for="confirm_password">Confirm Password</label>
      </div>
      <button type="submit">Sign Up</button>
    </form>
    <div class="bottom-text">
      Already have an account? <a href="login.php">Login</a>
    </div>
  </div>

</body>
</html>
