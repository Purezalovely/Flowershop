<?php
// Database connection
$host = "localhost";
$dbname = "flowershop_db";
$username = "root";
$password = ""; // default XAMPP password

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST["fullname"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $phone = trim($_POST["phone"] ?? '');
    $address = trim($_POST["address"] ?? '');
    $pass = trim($_POST["password"] ?? '');

    // Basic validation
    if (empty($fullname)) $errors[] = "Full Name is required.";
    if (empty($email)) $errors[] = "Email Address is required.";
    if (empty($phone)) $errors[] = "Phone number is required.";
    if (empty($pass)) $errors[] = "Password is required.";

    // If no errors, proceed to insert
    if (empty($errors)) {
        // Check if email or phone already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
        $check->bind_param("ss", $email, $phone);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errors[] = "Email or Phone number already exists.";
        } else {
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $fullname, $email, $hashed_password, $phone, $address);

            if ($stmt->execute()) {
                $success = "Registration successful! <a href='Login.php'>Login here</a>.";
            } else {
                $errors[] = "Error: " . $stmt->error;
            }
            $stmt->close();
        }

        $check->close();
    }
}
?>
<!-- HTML Content Below (Same as before, with PHP output for errors/success) -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FlowerShop Register</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" href="images/floweshop-modified.png" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Open+Sans&display=swap" rel="stylesheet">
  <style>
    * { padding: 5px; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; overflow-x: hidden; min-height: 100vh; }
    .splash-screen {
      position: fixed; top: 0; left: 0; width: 100%; height: 100%;
      background-color: #fdf6f0; display: flex; justify-content: center;
      align-items: center; flex-direction: column; z-index: 1000;
    }
    .splash-screen img { width: 100px; height: 100px; animation: spin 2.5s linear infinite; }
    .splash-screen h1 { margin-top: 20px; color: #2e8b8b; font-size: 2rem; }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    .form-box {
      max-width: 400px; margin: 80px auto; padding: 30px; background: #ffffff;
      border-radius: 12px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    .error { color: red; font-size: 0.9em; }
    .success { color: green; font-size: 1em; }
  </style>
</head>
<body>

<!-- Splash Screen -->
<div class="splash-screen" id="splash">
  <img src="https://cdn-icons-png.flaticon.com/512/869/869869.png" alt="Loading Flower">
  <h1>Loading Flower Shop...</h1>
</div>

<!-- Header Section -->
<header>
  <img src="images/floweshop-modified.png" alt="FlowerShop Logo" style="width: 150px; height: auto;">
  <h1 style="font-size: 3em;">Welcome to FlowerShop</h1>
  <p style="font-size: 1.2em;">Your one-stop shop for beautiful flowers and arrangements</p>
</header>

<!-- Registration Form -->
<div class="form-box">
  <h2>Register New Account</h2>

  <?php if (!empty($errors)): ?>
    <div class="error">
      <?php foreach ($errors as $error) echo "<p>$error</p>"; ?>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="success"><?php echo $success; ?></div>
  <?php endif; ?>

  <form method="POST" action="Register.php">
  <input type="text" name="fullname" placeholder="Full Name" required value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>" />
  <input type="email" name="email" placeholder="Email Address" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" />
  <input type="text" name="phone" placeholder="Phone Number" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" />
  <input type="text" name="address" placeholder="Address" value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>" />
  <input type="password" name="password" placeholder="Password" required />
  <button type="submit">Register</button>
  <p class="form-switch">Already have an account? <a href="Login.php">Login here</a></p>
</form>

</div>

<!-- Splash Screen JS -->
<script>
  window.addEventListener('load', () => {
    setTimeout(() => {
      document.getElementById('splash').style.display = 'none';
      document.body.style.overflow = 'auto';
    }, 2000);
  });
</script>

<!-- Footer -->
<footer>
  <p>&copy; 2025 FlowerShop PH. All rights reserved.</p>
</footer>

</body>
</html>  