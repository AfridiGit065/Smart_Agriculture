
<?php
session_start();

/* ================= DATABASE CONNECTION ================= */
$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){
    die("Database connection failed");
}
mysqli_set_charset($conn, "utf8mb4");

/* ================= LOGIN PROCESS ================= */
if($_SERVER["REQUEST_METHOD"]=="POST"){

    $login    = trim($_POST['login']);   // email or mobile
    $password = trim($_POST['password']);

    $sql = "
        SELECT user_id, password, role_id
        FROM users
        WHERE email='$login' OR phone='$login'
        LIMIT 1
    ";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) == 1){

        $row = mysqli_fetch_assoc($result);

        /* -------- PLAIN PASSWORD CHECK -------- */
        if($password === $row['password']){

            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['role_id'] = $row['role_id'];

            /* -------- ROLE BASED REDIRECT -------- */
            if($row['role_id'] == 1){
                header("Location: farmer.php");
            }
            elseif($row['role_id'] == 2){
                header("Location: trader.php");
            }
            elseif($row['role_id'] == 3){

                /* -------- ADMIN TYPE CHECK -------- */
                $a = mysqli_fetch_assoc(mysqli_query($conn,"
                    SELECT admin_type
                    FROM admins
                    WHERE user_id = {$row['user_id']}
                "));

                if($a && $a['admin_type'] == 'SYSTEM'){
                    header("Location: admin.php");     // System Admin
                } else {
                    header("Location: officer.php");   // Market Officer
                }
            }
            exit;

        } else {
            $error = "Wrong password";
        }

    } else {
        $error = "User not found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bangladesh Smart Agriculture Monitoring System</title>
<link rel="stylesheet" href="index.css">
</head>
<body>

<!-- Background -->
<div class="bg"></div>

<!-- Header -->
<header class="top-bar">
  <div class="top-left">
    <img src="1.jpg" class="logo-img">
    <div class="logo-text">
      <div class="bn">বাংলাদেশ স্মার্ট এগ্রিকালচার মনিটরিং সিস্টেম</div>
      <div class="en">Bangladesh Smart Agriculture Monitoring System (BSAMS)</div>
    </div>
  </div>

  <div class="top-right">
    <span>Helpline: +880-1316-448433</span>
    <span class="support">Support: <a href="#">support@gov.bd</a></span>
  </div>
</header>

<!-- Login Box -->
<div class="login-wrapper">
<div class="login-box">

  <h2>System Login</h2>
  <p>সিস্টেমে প্রবেশ করুন</p>

  <?php if(isset($error)){ ?>
    <p style="color:red;"><?php echo $error; ?></p>
  <?php } ?>

  <form method="POST">
    <input name="login" placeholder="Mobile / Email  |  মোবাইল / ইমেইল" required>
    <input type="password" name="password" placeholder="Password  |  পাসওয়ার্ড" required>
    <button type="submit">Login / লগইন</button>
  </form>

  <p class="signup">
    New user? <a href="signup.php">Create Account</a><br>
    নতুন ব্যবহারকারী? <a href="signup.php">একাউন্ট খুলুন</a>
  </p>

</div>
</div>

</body>
</html>
