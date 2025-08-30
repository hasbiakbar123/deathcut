<?php
session_start();
include "db.php";

// Hapus booking jika ada request hapus dan admin login
if(isset($_GET['hapus']) && isset($_SESSION['login'])){
    $id = intval($_GET['hapus']);
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo "<script>alert('Booking berhasil dihapus'); window.location='riwayat.php';</script>";
    exit;
}

// Ambil semua data booking
$sql = "SELECT * FROM bookings ORDER BY id DESC";
$result = $conn->query($sql);
if (!$result) { die("Query gagal: " . $conn->error); }
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Booking</title>
<link rel="stylesheet" href="style.css">
<script>
function openConfirm(id){
    document.getElementById('confirm-popup').style.display='block';
    document.getElementById('hapus-id').value=id;
}
function closeConfirm(){
    document.getElementById('confirm-popup').style.display='none';
}
function submitDelete(){
    var id=document.getElementById('hapus-id').value;
    window.location='riwayat.php?hapus='+id;
}
</script>
</head>
<body>
<header>
<h2>Deathcut Barbershop</h2>
<nav>
<a href="index.php">Booking</a>
<?php if(isset($_SESSION['login'])): ?><a href="logout.php">Logout</a><?php endif; ?>
</nav>
</header>

<main class="riwayat">
<div class="card riwayat">
<h3>Riwayat Booking</h3>
<div style="overflow-x:auto;">
<table>
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Nomor WA</th>
<th>Barber</th>
<th>Layanan</th>
<th>Email</th>
<th>Tanggal</th>
<th>Jam</th>
<?php if(isset($_SESSION['login'])) echo "<th>Aksi</th>"; ?>
</tr>
</thead>
<tbody>
<?php
if ($result->num_rows > 0) {
    $no = 1;
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$no++."</td>";
        echo "<td>".htmlspecialchars($row['nama'])."</td>";
        echo "<td>".htmlspecialchars($row['wa'])."</td>";
        echo "<td>".htmlspecialchars($row['barber'])."</td>";
        echo "<td>".htmlspecialchars($row['layanan'])."</td>";
        echo "<td>".htmlspecialchars($row['email'])."</td>";
        echo "<td>".htmlspecialchars($row['tanggal'])."</td>";
        echo "<td>".htmlspecialchars($row['jam'])."</td>";
        if(isset($_SESSION['login'])){
            echo "<td><button class='btn-hapus' onclick='openConfirm(".$row['id'].")'>Hapus</button></td>";
        }
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='9' style='text-align:center;'>Belum ada booking</td></tr>";
}
?>
</tbody>
</table>
</div>
</div>
</main>

<!-- POPUP KONFIRMASI HAPUS -->
<div id="confirm-popup" class="popup">
<div class="popup-content">
<span class="close" onclick="closeConfirm()">X</span>
<h3>Konfirmasi Hapus</h3>
<p>Apakah Anda yakin ingin menghapus booking ini?</p>
<input type="hidden" id="hapus-id">
<button onclick="submitDelete()">Ya, Hapus</button>
<button onclick="closeConfirm()" style="background:#777;margin-left:10px;">Batal</button>
</div>
</div>

</body>
</html>
