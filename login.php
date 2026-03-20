<?php
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        die('Please enter email and password.');
    }

    $stmt = $conn->prepare("SELECT id, name, password_hash FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $name, $password_hash);
        $stmt->fetch();

        if (password_verify($password, $password_hash)) {
            // Login success
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;

            // Redirect to home or booking page
            header("Location: index.php");
            exit;
        } else {
            die('Incorrect password.');
        }
    } else {
        die('No account found with that email.');
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login | FindADoc</title>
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

    .login-box {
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

    .login-box h2 {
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

  <div class="login-box" role="main" aria-label="Login form">
    <h2>Login to Your Account</h2>
    <form action="login.php" method="POST" autocomplete="off" novalidate>
      <div class="input-group">
        <input type="email" id="email" name="email" placeholder=" " required autocomplete="email" />
        <label for="email">Email</label>
      </div>
      <div class="input-group">
        <input type="password" id="password" name="password" placeholder=" " required autocomplete="current-password" />
        <label for="password">Password</label>
      </div>
      <button type="submit">Login</button>
    </form>
    <div class="bottom-text">
      Don't have an account? <a href="signup.php">Sign Up</a>
    </div>
  </div>

</body>
</html>
