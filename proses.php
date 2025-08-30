<?php
session_start();
include 'db.php';

$nama = $_POST['nama'] ?? '';
$wa = $_POST['wa'] ?? '';
$email = $_POST['email'] ?? '';
$barber = $_POST['barber'] ?? '';
$layanan = $_POST['layanan'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$jam = $_POST['jam'] ?? '';

if(!$nama || !$wa || !$email || !$barber || !$layanan || !$tanggal || !$jam){
    die("Data booking tidak lengkap!");
}

// ===== Cek double booking =====
$cek = $conn->prepare("SELECT * FROM bookings WHERE barber=? AND tanggal=? AND jam=?");
if ($cek === false) {
    die("Prepare cek double booking gagal: " . $conn->error);
}
$cek->bind_param("sss", $barber, $tanggal, $jam);
$cek->execute();
$result = $cek->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Slot jam ini sudah penuh!');window.location='index.php';</script>";
    exit;
}

// ===== Insert booking =====
$stmt = $conn->prepare("INSERT INTO bookings (nama, wa, email, barber, layanan, tanggal, jam) VALUES (?,?,?,?,?,?,?)");
if ($stmt === false) {
    die("Prepare insert booking gagal: " . $conn->error);
}
$stmt->bind_param("sssssss", $nama, $wa, $email, $barber, $layanan, $tanggal, $jam);
$execute = $stmt->execute();

if (!$execute) {
    die("Booking gagal: " . $stmt->error);
}

$stmt->close();
$cek->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Booking Berhasil</title>
<link rel="stylesheet" href="style.css">
<script>
function closePopup() {
    document.getElementById('popup').style.display='none';
    window.location='index.php';
}
</script>
</head>
<body>
<div id="popup" class="popup" style="display:block;">
  <div class="popup-content">
    <span class="close" onclick="closePopup()">X</span>
    <h3>Booking Berhasil!</h3>
    <p>
    <strong>Nama:</strong> <?php echo htmlspecialchars($nama); ?><br>
    <strong>WA:</strong> <?php echo htmlspecialchars($wa); ?><br>
    <strong>Email:</strong> <?php echo htmlspecialchars($email); ?><br>
    <strong>Tanggal:</strong> <?php echo htmlspecialchars($tanggal); ?><br>
    <strong>Jam:</strong> <?php echo htmlspecialchars($jam); ?><br>
    <strong>Barber:</strong> <?php echo htmlspecialchars($barber); ?><br>
    <strong>Layanan:</strong> <?php echo htmlspecialchars($layanan); ?>
    </p>
    <button style="margin-top:10px;" onclick="closePopup()">Kembali</button>
  </div>
</div>
</body>
</html>
