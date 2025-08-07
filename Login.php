<?php
session_start();
include('admin/db_connect.php');

$error = '';
$login_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $login_success = true;
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FlowerShop Login</title>
  <link rel="stylesheet" href="style.css"/>
  <link rel="icon" href="images/floweshop-modified.png" type="image/x-icon"/>
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Open+Sans&display=swap" rel="stylesheet"/>
  <style>
    * { padding: 5px; box-sizing: border-box; }

    body {
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
      min-height: 100vh;
    }

    .splash-screen {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-color: #fdf6f0;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      z-index: 1000;
    }

    .splash-screen img {
      width: 100px;
      height: 100px;
      animation: spin 2.5s linear infinite;
    }

    .splash-screen h1 {
      margin-top: 20px;
      color: #2e8b8b;
      font-size: 2rem;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .form-box {
      max-width: 400px;
      margin: 80px auto;
      padding: 30px;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .social-login-buttons {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 20px;
    }

    .social-login-buttons a {
      display: block;
      width: 50px;
      height: 50px;
      background-size: contain;
      background-position: center;
      background-repeat: no-repeat;
      text-decoration: none;
      border-radius: 8px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .social-login-buttons a:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .facebook-btn {
      background-image: url("images/facebook.png");
    }

    .google-btn {
      background-image: url("images/gmail.png");
    }

    .instagram-btn {
      background-image: url("images/instagram.png");
    }

    footer {
      text-align: center;
      padding: 20px;
      font-size: 14px;
      background: #2e8b8b;
      margin-top: 40px;
    }

    .error {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<!-- Splash Screen -->
<div class="splash-screen" id="splash">
  <img src="https://cdn-icons-png.flaticon.com/512/869/869869.png" alt="Loading Flower">
  <h1>Loading Flower Shop...</h1>
</div>

<!-- Main Content -->
<div id="main" style="display: none;">
  <header>
    <img src="images/floweshop-modified.png" alt="FlowerShop Logo" style="width: 150px; height: auto;">
    <h1 style="font-size: 3em;">Welcome to FlowerShop</h1>
    <p style="font-size: 1.2em;">Your one-stop shop for beautiful flowers and arrangements</p>
  </header>

  <div class="form-box">
    <h2>Login to Your Account</h2>

    <?php if (!empty($error)): ?>
      <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" id="loginForm" action="">
      <input type="email" name="email" placeholder="Email" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit" name="login">Login</button>
      <p class="form-switch">New here? <a href="Register.php">Create an account</a></p>
      <p class="forgot-pass"><a href="forgetpass.php">Forgot your password?</a></p>
    </form>

    <div class="social-login-buttons">
      <a href="https://www.facebook.com/" target="_blank" class="facebook-btn" title="Login with Facebook"></a>
      <a href="https://accounts.google.com/" target="_blank" class="google-btn" title="Login with Google"></a>
      <a href="https://www.instagram.com/" target="_blank" class="instagram-btn" title="Login with Instagram"></a>
    </div>
  </div>
</div>

<!-- Terms and Conditions Modal -->
<div id="termsModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000; justify-content:center; align-items:center;">
  <div style="background:#fff; padding:20px; border-radius:10px; max-width:500px; width:90%; text-align:center;">
    <h3>Terms and Conditions</h3>
    <p style="max-height:300px; overflow-y:auto; text-align:left;">
      By logging in, you agree to our Terms and Conditions. Please read them carefully before continuing.
      <br><br>
      1. Respect our content and policies.<br>
      2. Do not misuse the website features.<br>
      3. Your data will be stored securely in compliance with our Privacy Policy.<br>
      4. We may update these terms periodically without prior notice.<br><br>
      Thank you for trusting Us!
    </p>
    <button onclick="acceptTerms()" style="background:#2e8b8b; color:white; border:none; padding:10px 20px; margin-top:15px; border-radius:5px;">Accept</button>
    <br><br>
    <button onclick="closeModal()" style="background:#2e8b8b; border:none; padding:8px 16px; border-radius:5px;">Cancel</button>
  </div>
</div>

<!-- JS to hide splash -->
<script>
  window.addEventListener('load', () => {
    setTimeout(() => {
      document.getElementById('splash').style.display = 'none';
      document.getElementById('main').style.display = 'block';
      document.body.style.overflowY = 'auto';
    }, 2000);
  });
</script>

<?php if ($login_success): ?>
<script>
  window.addEventListener('DOMContentLoaded', () => {
    document.getElementById('termsModal').style.display = 'flex';
  });

  function acceptTerms() {
    window.location.href = "Home.php";
  }

  function closeModal() {
    document.getElementById('termsModal').style.display = 'none';
    // Clear session and reload login page to force login again
    window.location.href = "login.php";
  }
</script>
<?php endif; ?>

<!-- Footer -->
<footer>
  <p style="font-size: 14px;">&copy; 2025 FlowerShop PH. All rights reserved.</p>
</footer>

</body>
</html>
