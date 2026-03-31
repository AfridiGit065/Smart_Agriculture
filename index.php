<?php
session_start();

/* যদি লগইন করা থাকে তাহলে সরাসরি ড্যাশবোর্ডে যাবে */
if(isset($_SESSION['user_id']) && $_SESSION['role_id'] == 1){
    header("Location: farmer.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>বাংলাদেশ স্মার্ট এগ্রিকালচার</title>

<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Hind Siliguri', sans-serif;
}

body{
    background:linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
               url("farmer_bg.jpg") no-repeat center center/cover;
    min-height:100vh;
    color:#fff;
}

/* ===== HEADER ===== */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 8%;
}

.logo-area{
    display:flex;
    align-items:center;
    gap:15px;
}

.logo{
    width:60px;
    height:60px;
    border-radius:50%;
}

.header h2{
    font-size:22px;
}

.login-btn{
    padding:8px 16px;
    border:1px solid #fff;
    border-radius:6px;
    color:#fff;
    text-decoration:none;
    transition:.3s;
}

.login-btn:hover{
    background:#1e7c3a;
    border-color:#1e7c3a;
}

/* ===== HERO SECTION ===== */
.hero{
    text-align:center;
    padding:150px 20px;
    max-width:900px;
    margin:auto;
}

.hero h1{
    font-size:42px;
    margin-bottom:20px;
    line-height:1.4;
}

.hero p{
    font-size:18px;
    margin-bottom:40px;
    opacity:0.9;
}

/* ===== BUTTONS ===== */
.button-group{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
}

.cta-btn{
    padding:14px 30px;
    background:#1e7c3a;
    border-radius:8px;
    text-decoration:none;
    color:#fff;
    font-weight:600;
    font-size:16px;
    transition:.3s;
}

.cta-btn:hover{
    background:#145a2a;
}

.fair-btn{
    padding:14px 30px;
    background:#ffffff;
    color:#0b7a3b;
    border-radius:8px;
    text-decoration:none;
    font-weight:700;
    font-size:16px;
    transition:.3s;
}

.fair-btn:hover{
    background:#e8f5e9;
    transform:translateY(-2px);
}

/* ===== FOOTER ===== */
.footer{
    text-align:center;
    padding:20px;
    margin-top:60px;
    font-size:14px;
    opacity:0.85;
}

@media(max-width:768px){
    .hero h1{
        font-size:28px;
    }
}

</style>
</head>

<body>

<!-- ===== HEADER ===== -->
<header class="header">
    <div class="logo-area">
        <img src="1.jpg" class="logo">
        <div>
            <h2>বাংলাদেশ স্মার্ট কৃষি ও বাজার পর্যবেক্ষণ ব্যবস্থা</h2>
            <small>ডিজিটাল কৃষি ব্যবস্থাপনা প্ল্যাটফর্ম</small>
        </div>
    </div>

    <a href="login.php" class="login-btn">লগইন</a>
</header>

<!-- ===== HERO ===== -->
<section class="hero">
    <h1>ডিজিটাল কৃষি ব্যবস্থাপনার জন্য আপনার বিশ্বস্ত সাথী</h1>
    <p>
        সরকারি ফসলের দাম যাচাই করুন, নিজের বিক্রির প্রস্তাব জমা দিন,
        এবং কৃষি সংক্রান্ত সর্বশেষ তথ্য এক প্ল্যাটফর্মে পান।
    </p>

    <div class="button-group">
        <a href="login.php" class="cta-btn">লগইন করে শুরু করুন</a>
        <a href="fairprice.php" class="fair-btn">আজকের ন্যায্য বাজারদর দেখুন</a>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    © <?php echo date("Y"); ?> Government of Bangladesh | krishi.gov.bd
</footer>

</body>
</html>
