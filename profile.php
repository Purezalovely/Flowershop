<?php
include('admin/db_connect.php');
session_start();

// Use either user_id or fullname depending on your current session logic
$fullname = $_SESSION['fullname'] ?? null;

if (!$fullname) {
    echo "<p style='text-align:center; margin-top: 50px;'>Please log in to access your profile.</p>";
    exit;
}

// Handle update
if (isset($_POST['update'])) {
    $new_fullname = $_POST['fullname'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    $update = $conn->prepare("UPDATE orders SET fullname=?, address=?, phone=? WHERE fullname=?");
    $update->bind_param("ssss", $new_fullname, $address, $phone, $fullname);

    if ($update->execute()) {
        $_SESSION['fullname'] = $new_fullname; // update session
        $fullname = $new_fullname;
        $msg = "Profile updated successfully!";
    } else {
        $msg = "Update failed.";
    }
}

// Handle delete
if (isset($_POST['delete'])) {
    $delete = $conn->prepare("DELETE FROM orders WHERE fullname=?");
    $delete->bind_param("s", $fullname);
    $delete->execute();

    session_destroy();
    header("Location: index.php"); // redirect to homepage
    exit;
}

// Fetch one recent order just for profile info
$stmt = $conn->prepare("SELECT * FROM orders WHERE fullname=? ORDER BY created_at DESC LIMIT 1");
$stmt->bind_param("s", $fullname);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Profile</title>
  <link rel="stylesheet" href="account.css"/>
  <link rel="icon" href="images/floweshop-modified.png" type="image/x-icon" />
</head>
<body>
  <div class="profile-container">
    <h1>My Profile</h1>
    <?php if (isset($msg)) echo "<p class='message'>$msg</p>"; ?>
    <form method="POST">
      <label>Full Name</label>
      <input type="text" name="fullname" value="<?= htmlspecialchars($profile['fullname'] ?? '') ?>" required>

      <label>Address</label>
      <input type="text" name="address" value="<?= htmlspecialchars($profile['address'] ?? '') ?>">

      <label>Phone</label>
      <input type="text" name="phone" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>">

      <div class="profile-actions">
        <button type="submit" name="update" class="btn-update">Update</button>
        <button type="submit" name="delete" class="btn-delete" onclick="return confirm('Are you sure you want to delete your account?')">Delete Account</button>
      </div>
    </form>
  </div>
</body>
</html>
