<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Booking Deathcut</title>
<link rel="stylesheet" href="style.css">
<script>
// Set tanggal minimum ke hari ini
function setMinDate(){
  const today=new Date().toISOString().split("T")[0];
  document.getElementById("tanggal").setAttribute("min",today);
}
window.onload=setMinDate;

// Popup booking
function closePopup(id){ document.getElementById(id).style.display='none'; }

// Popup login
function openLogin(){ document.getElementById('login-popup').style.display='block'; }
function closeLogin(){ document.getElementById('login-popup').style.display='none'; }

// Popup notifikasi login
function showNotif(id){
  const notif=document.getElementById(id);
  notif.style.display='block';
  setTimeout(()=>{ notif.style.display='none'; },3500);
}
</script>
</head>
<body>
<header>
<h2>Deathcut Booking</h2>
<nav>
<?php if(isset($_SESSION['login'])): ?>
  <a href="riwayat.php">Riwayat</a>
  <a href="logout.php">Logout</a>
<?php else: ?>
  <a href="#" onclick="openLogin()" class="btn-login">Login</a>
<?php endif; ?>
</nav>
</header>

<main>
<div class="card">
<h3>Form Booking</h3>
<form method="POST" action="proses.php">
<label>Nama:</label>
<input type="text" name="nama" required>
<label>No. WhatsApp:</label>
<input type="text" name="wa" required placeholder="0812xxxxxxx">
<label>Email:</label>
<input type="email" name="email" required>
<label>Pilih Barber:</label>
<select name="barber" required>
<option value="">-- Belum Memilih --</option>
<option value="Abi">Abi</option>
<option value="Topan">Topan</option>
</select>
<label>Pilih Layanan:</label>
<select name="layanan" required>
<option value="Basic Cut - 25k - 30 menit">Basic Cut - 25k</option>
<option value="Fade Cut - 30k - 45 menit">Fade Cut - 30k</option>
<option value="Hair Tattoo - 5k - 10 menit">Hair Tattoo - 5k</option>
</select>
<label>Tanggal:</label>
<input type="date" id="tanggal" name="tanggal" required>
<label>Jam:</label>
<select name="jam" required>
<?php for($i=10;$i<=23;$i++){ echo "<option value='$i:00'>$i:00</option>"; } ?>
</select>
<button type="submit">Booking Sekarang</button>
</form>
</div>
</main>

<!-- POPUP LOGIN -->
<div id="login-popup" class="login-popup">
  <div class="login-popup-content">
    <span class="close" onclick="closeLogin()">X</span>
    <h3>Login Admin</h3>
    <form method="POST">
      <input type="text" name="user" placeholder="ID Admin" required>
      <input type="password" name="pass" placeholder="Password" required>
      <button type="submit" name="login">Login</button>
    </form>
  </div>
</div>

<!-- Login Notification -->
<div id="login-success" class="login-notif success">
    <span class="close" onclick="this.parentElement.style.display='none'"></span>
    Login berhasil!
</div>
<div id="login-fail" class="login-notif error">
    <span class="close" onclick="this.parentElement.style.display='none'"></span>
    ID atau Password salah!
</div>

<?php
if(isset($_POST['login'])){
  $user=$_POST['user']; 
  $pass=$_POST['pass'];
  if($user=="deathcutabi" && $pass=="23091998hasbi"){
    $_SESSION['login']=true;
    echo "<script>showNotif('login-success'); setTimeout(()=>{window.location='index.php'},1500);</script>";
  }else{
    echo "<script>showNotif('login-fail');</script>";
  }
}
?>
</body>
</html>
