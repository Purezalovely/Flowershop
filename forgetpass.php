<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password - FlowerShop</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" href="images/floweshop-modified.png" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Open+Sans&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Open Sans', sans-serif;
      background-color: #fdf6f0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .forgot-box {
      background: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    .forgot-box h2 {
      margin-bottom: 20px;
      color: #2e8b8b;
    }

    .forgot-box input[type="email"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    .forgot-box button {
      background-color: #2e8b8b;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    .forgot-box a {
      display: block;
      margin-top: 20px;
      text-decoration: none;
      color: #2e8b8b;
      font-size: 14px;
    }

    .forgot-box a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="forgot-box">
    <h2>Forgot Your Password?</h2>
    <p>Enter your email address and we’ll send you a link to reset your password.</p>
    <form action="#" method="POST">
      <input type="email" name="email" placeholder="Enter your email" required>
      <button type="submit">Send Reset Link</button>
    </form>
    <a href="Login.php">← Back to Login</a>
  </div>
</body>
</html>
