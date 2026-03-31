<?php
$conn = mysqli_connect("localhost","root","","smart_agriculture");
if(!$conn){
    die("Database connection failed");
}
mysqli_set_charset($conn, "utf8mb4");

$markets = [];
$mq = mysqli_query($conn, "SELECT market_id, market_name FROM markets ORDER BY market_name ASC");
if($mq){
    while($row = mysqli_fetch_assoc($mq)){
        $markets[] = $row;
    }
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $name     = $_POST['name'] ?? '';
    $mobile   = $_POST['mobile'] ?? '';
    $email    = $_POST['email'] ?? '';
    $nid      = $_POST['nid'] ?? '';
    $dob      = $_POST['dob'] ?? '';
    $roleName = $_POST['role'] ?? '';
    $division = $_POST['division'] ?? '';
    $district = $_POST['district'] ?? '';
    $market_id = $_POST['market_id'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if(!(strlen($nid)==10 || strlen($nid)==13 || strlen($nid)==17)){
        echo "<script>alert('Invalid NID number');</script>";
    }
    elseif($password !== $confirm){
        echo "<script>alert('Password does not match');</script>";
    }
    else{

        /* ---------- ROLE ID ---------- */
        
        $roleNameDB = ($roleName == 'Officer') ? 'Admin' : $roleName;
        
        $roleQ = mysqli_query($conn,"SELECT role_id FROM roles WHERE role_name='$roleNameDB'");
        $role  = mysqli_fetch_assoc($roleQ);
        $role_id = $role['role_id'] ?? null;

        if(!$role_id){
            echo "<script>alert('Invalid role selected');</script>";
        } else {

            mysqli_query($conn,"
                INSERT INTO users (name,email,password,phone,location,role_id)
                VALUES ('$name','$email','$password','$mobile','$district','$role_id')
            ");

            $user_id = mysqli_insert_id($conn);

            /* ---------- FARMER ---------- */
            if($roleName=="Farmer"){
                mysqli_query($conn,"
                    INSERT INTO farmers (user_id,farm_location)
                    VALUES ($user_id,'$district')
                ");
            }

            /* ---------- TRADER (FIXED) ---------- */
            elseif($roleName=="Trader"){
                // Market ID comes directly from dropdown
                $market_id = (int)$market_id;
                if($market_id > 0){
                    mysqli_query($conn,"
                        INSERT INTO traders (user_id,business_type,market_id)
                        VALUES ($user_id,'Trader',$market_id)
                    ");
                }
            }

            /* ---------- OFFICER ---------- */
            elseif($roleName=="Officer"){ // Check for 'Officer' explicitly
                mysqli_query($conn,"
                    INSERT INTO admins (user_id, admin_type)
                    VALUES ($user_id, 'OFFICER')
                ");
            }


            echo "<script>
                alert('Account Created Successfully!');
                window.location.href='index.php';
            </script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BSAMS - Create Account</title>
<link rel="stylesheet" href="signup.css">
</head>
<body>

<header class="top-bar">
  <div class="top-left">
    <img src="2.jpg" class="logo-img">
    <div class="logo-text">
      <div class="bn-text">বাংলাদেশ স্মার্ট এগ্রিকালচার মনিটরিং সিস্টেম</div>
      <div class="en-text">Bangladesh Smart Agriculture Monitoring System</div>
    </div>
  </div>
</header>

<div class="bg-blur"></div>

<div class="signup-wrapper">
<form class="signup-box" method="POST">

<h2>Create Account <span class="bn">নতুন একাউন্ট তৈরি করুন</span></h2>

<input type="text" name="name" placeholder="Full Name / নাম লিখুন" required>
<input type="text" name="mobile" placeholder="Mobile Number / মোবাইল নাম্বার" required>
<input type="email" name="email" placeholder="Email / ইমেইল">
<input type="text" name="nid" placeholder="NID Number / জাতীয় পরিচয়পত্র নম্বর" required>
<input type="date" name="dob" class="full-row" required>

<select name="role" id="roleSelect" class="full-row" required>
  <option value="">Select Role</option>
  <option value="Farmer">Farmer / কৃষক</option>
  <option value="Trader">Trader / ব্যবসায়ী</option>
  <option value="Officer">Market Officer</option>
</select>

<input type="text" id="farmerCard" placeholder="Farmer Card No" class="full-row" style="display:none">
<input type="text" id="tradeLicense" placeholder="Trade License No" class="full-row" style="display:none">
<input type="text" id="govId" placeholder="Govt Employee ID" class="full-row" style="display:none">

<select name="division" id="division" class="full-row" required>
  <option value="">Select Division</option>
</select>

<select name="district" id="district" class="full-row" required>
  <option value="">Select District</option>
</select>

<select name="market_id" class="full-row" id="marketSelect">
  <option value="">Select Market / বাজার নির্বাচন করুন</option>
  <?php foreach($markets as $m){ ?>
    <option value="<?= $m['market_id']; ?>"><?= $m['market_name']; ?></option>
  <?php } ?>
</select>

<input type="password" name="password" placeholder="Password" required>
<input type="password" name="confirm" placeholder="Confirm Password" required>

<button type="submit" class="signup-btn">Create Account</button>

<p class="login-text">
Already have an account? <a href="index.php">Login</a>
</p>

</form>
</div>

<script>
/* -------- Division → District -------- */
const data={
  Dhaka:["Dhaka","Faridpur","Gazipur","Gopalganj","Kishoreganj","Madaripur","Manikganj","Munshiganj","Narayanganj","Narsingdi","Rajbari","Shariatpur","Tangail"],
  Chattogram:["Bandarban","Brahmanbaria","Chandpur","Chattogram","Cumilla","Cox's Bazar","Feni","Khagrachhari","Lakshmipur","Noakhali","Rangamati"],
  Rajshahi:["Bogura","Chapainawabganj","Joypurhat","Naogaon","Nator","Pabna","Rajshahi","Sirajganj"],
  Khulna:["Bagerhat","Chuadanga","Jashore","Jhenaidah","Khulna","Kushtia","Magura","Meherpur","Narail","Satkhira"],
  Barishal:["Barguna","Barishal","Bhola","Jhalokati","Patuakhali","Pirojpur"],
  Sylhet:["Habiganj","Moulvibazar","Sunamganj","Sylhet"],
  Rangpur:["Dinajpur","Gaibandha","Kurigram","Lalmonirhat","Nilphamari","Panchagarh","Rangpur","Thakurgaon"],
  Mymensingh:["Jamalpur","Mymensingh","Netrokona","Sherpur"]
};

const division=document.getElementById("division");
const district=document.getElementById("district");
for(let d in data){
  division.innerHTML+=`<option value="${d}">${d}</option>`;
}
division.addEventListener("change",()=>{
  district.innerHTML="<option value=''>Select District</option>";
  data[division.value]?.forEach(x=>{
    district.innerHTML+=`<option value="${x}">${x}</option>`;
  });
});

/* -------- Role UI -------- */
const role=document.getElementById("roleSelect");
const farmer=document.getElementById("farmerCard");
const trader=document.getElementById("tradeLicense");
const officer=document.getElementById("govId");

role.addEventListener("change",()=>{
  farmer.style.display=trader.style.display=officer.style.display="none";
  if(role.value==="Farmer") farmer.style.display="block";
  if(role.value==="Trader") trader.style.display="block";
  if(role.value==="Officer") officer.style.display="block";
});
</script>

</body>
</html>
