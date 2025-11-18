<?php
include 'koneksi.php';

if (!isset($_POST['kode_rfid']) || !isset($_POST['total'])) {
    echo "Data tidak lengkap!";
    exit;
}

$kode_rfid = trim($_POST['kode_rfid']);
$total = (int) $_POST['total'];

$cek_kartu = mysqli_query($conn, "SELECT * FROM rfid_card WHERE kode_rfid='$kode_rfid'");
if (mysqli_num_rows($cek_kartu) == 0) {
    echo "Kartu tidak dikenal!";
    exit;
}

$kartu = mysqli_fetch_assoc($cek_kartu);
$id_rfid = $kartu['id_rfid'];

$cek_siswa = mysqli_query($conn, "SELECT * FROM siswa WHERE id_rfid='$id_rfid'");
if (mysqli_num_rows($cek_siswa) == 0) {
    echo "Kartu belum terdaftar di data siswa!";
    exit;
}

$siswa = mysqli_fetch_assoc($cek_siswa);
$saldo = (int) $siswa['saldo'];
$nama  = htmlspecialchars($siswa['nama']);

if ($saldo < $total) {
    echo "Maaf, saldo anda tidak cukup. Mohon top up untuk melanjutkan transaksi.<br><br><br>";
    echo "Nama: $nama<br>";
    echo "Saldo: Rp " . number_format($saldo, 0, ',', '.');
    exit;
}

$saldo_baru = $saldo - $total;
$update = mysqli_query($conn, "UPDATE siswa SET saldo='$saldo_baru' WHERE id_rfid='$id_rfid'");

if ($update) {
    echo "OK";
} else {
    echo "Terjadi kesalahan saat memperbarui saldo!";
}
?>
