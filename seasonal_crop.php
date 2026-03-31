<?php
/* ====== SEASON DETECTION ====== */
$month = date('n'); // 1-12

if($month >= 11 || $month <= 2){
    $season = "রবি মৌসুম";
    $crops = [
        "গম",
        "সরিষা",
        "আলু",
        "মসুর ডাল",
        "পেঁয়াজ",
        "রসুন"
    ];
}
elseif($month >= 3 && $month <= 6){
    $season = "খরিফ-১ মৌসুম";
    $crops = [
        "আউশ ধান",
        "পাট",
        "ভুট্টা",
        "তিল",
        "মুগ ডাল"
    ];
}
else{
    $season = "খরিফ-২ মৌসুম";
    $crops = [
        "আমন ধান",
        "কাঁঠাল",
        "লাউ",
        "কুমড়া",
        "শসা"
    ];
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>মৌসুমি ফসলের পরামর্শ | BSAMS</title>
<link rel="stylesheet" href="farmer.css">
<style>
.page-wrap{
    max-width:900px;
    margin:40px auto;
}
.season-box{
    background:#ffffffee;
    padding:25px;
    border-radius:14px;
    box-shadow:0 15px 30px rgba(0,0,0,.2);
}
.season-title{
    color:#0b7a34;
    font-size:22px;
    margin-bottom:10px;
}
.crop-list{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:15px;
    margin-top:20px;
}
.crop-item{
    background:#e8f5e9;
    padding:12px;
    text-align:center;
    border-radius:8px;
    font-weight:600;
    color:#1b5e20;
}
.note{
    margin-top:20px;
    font-size:14px;
    background:#fff3cd;
    padding:12px;
    border-left:5px solid #ff9800;
}
.back-btn{
    display:inline-block;
    margin-top:25px;
    background:#0b7a34;
    color:#fff;
    padding:10px 18px;
    border-radius:6px;
    text-decoration:none;
}
</style>
</head>
<body>

<div class="page-wrap">
    <div class="season-box">
        <div class="season-title">
            🌾 বর্তমান <?php echo $season; ?> অনুযায়ী ফসলের পরামর্শ
        </div>

        <div class="crop-list">
            <?php foreach($crops as $crop){ ?>
                <div class="crop-item"><?php echo $crop; ?></div>
            <?php } ?>
        </div>

        <div class="note">
            ⚠️ এই পরামর্শগুলো সরকারি কৃষি নির্দেশিকা ও মৌসুমি চাষ পদ্ধতির উপর ভিত্তি করে তৈরি।  
            জমির ধরন ও আবহাওয়া অনুযায়ী স্থানীয় কৃষি কর্মকর্তার পরামর্শ নেওয়া উত্তম।
        </div>

        <a href="farmer.php" class="back-btn">← ড্যাশবোর্ডে ফিরে যান</a>
    </div>
</div>

</body>
</html>
