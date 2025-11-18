<?php
include 'koneksi.php';

function rupiah($angka){
    return "Rp " . number_format($angka, 0, ',', '.');
}

if (isset($_POST['kode_rfid']) && isset($_POST['nominal'])) {
    $kode_rfid = $_POST['kode_rfid'];
    $nominal = floatval($_POST['nominal']);

    if ($nominal <= 0) {
        $error = "Nominal tidak valid!";
    } else {

        $res_rfid = mysqli_query($conn, "SELECT id_rfid FROM rfid_card WHERE kode_rfid='$kode_rfid'");
        if (mysqli_num_rows($res_rfid) == 0) {
            $error = "Kartu RFID tidak ditemukan!";
        } else {
            $data_rfid = mysqli_fetch_assoc($res_rfid);
            $id_rfid = $data_rfid['id_rfid'];

            $res_siswa = mysqli_query($conn, "SELECT nama, saldo FROM siswa WHERE id_rfid='$id_rfid'");
            if (mysqli_num_rows($res_siswa) == 0) {
                $error = "Siswa tidak ditemukan!";
            } else {
                $data_siswa = mysqli_fetch_assoc($res_siswa);
                $nama = $data_siswa['nama'];
                $saldo_lama = floatval($data_siswa['saldo']);
                $saldo_baru = $saldo_lama + $nominal;

                $update = mysqli_query($conn, "UPDATE siswa SET saldo='$saldo_baru' WHERE id_rfid='$id_rfid'");

                if ($update) {
                    
                    header("Location: topup.php?success=1&nama=" . urlencode($nama) . "&nominal=" . $nominal . "&saldo_lama=" . $saldo_lama . "&saldo_baru=" . $saldo_baru);
                    exit;
                } else {
                    $error = "Gagal update saldo!";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Topup StecuPay</title>
<style>

@import url('https://fonts.googleapis.com/css2?family=Alan+Sans:wght@300..900&family=BBH+Sans+Bogle&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lora:ital,wght@0,400..700;1,400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wdth,wght@0,75,100..900;1,75,100..900&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    background: #f4f6f8;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height: 100dvh;
    overflow: hidden;
}

.card {
    background: #fff;
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    width: 360px;
}

h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
    font-weight: 1000;
}

label {
    font-weight: bold;
    display: block;
    margin-bottom: 6px;
}

input[type="text"], input[type="number"] {
    width: 100%;
    padding: 12px 10px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
    box-sizing: border-box;
    transition: border-color 0.3s, box-shadow 0.3s;
}

input[type="text"]:focus, input[type="number"]:focus {
    border-color: #007bff;
    box-shadow: 0 0 6px rgba(0,123,255,0.3);
    outline: none;
}

button {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 8px;
    background: #0000ff;
    color: #fff;
    font-size: 18px;
    cursor: pointer;
    transition: background 0.3s;
}

button:hover {
    background: #0056b3;
}

.success {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}

.error {
    background: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}
</style>
</head>
<body>

<div class="card">
    <h2>Topup StecuPay</h2>

    <?php 
    if(isset($error)) echo "<div class='error'>$error</div>"; 
    if(isset($_GET['success']) && $_GET['success']==1) {
        $nama = $_GET['nama'];
        $nominal = floatval($_GET['nominal']);
        $saldo_lama = floatval($_GET['saldo_lama']);
        $saldo_baru = floatval($_GET['saldo_baru']);
        echo '<div class="success">
                        Topup Berhasil!<br><br>
                        Nama: <b>' . $nama . '</b><br>
                        Nominal: <b>' . rupiah($nominal) . '</b><br><br>
                        Saldo Sebelumnya: ' . rupiah($saldo_lama) . '<br>
                        Saldo Sekarang: <b id="saldo-anim">' . rupiah($saldo_lama) . '</b>
                    </div>';

    }
    ?>

    <form method="POST">
        <label>Kode RFID:</label>
        <input type="text" name="kode_rfid" required>

        <label>Nominal Topup:</label>
        <input type="number" name="nominal" required>

        <button type="submit">Top Up Sekarang</button>

        <a href="cek_saldo.php" style="display:block; text-align:center; margin-top:2px; padding:12px 0; color:#9e9e9e; border-radius:8px; text-decoration:none; font-size: 14px; transition: background 0.3s;">
        kembali
        </a>

    </form>
</div>

<script>
    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID', {minimumFractionDigits: 0});
    }

    document.addEventListener("DOMContentLoaded", function() {
        let saldoElem = document.getElementById("saldo-anim");
        if (!saldoElem) return;

        let saldoAwal = <?php echo $saldo_lama; ?>;
        let saldoAkhir = <?php echo $saldo_baru; ?>;
        let duration = 1000;
        let startTime = null;

        function animateSaldo(timestamp) {
            if (!startTime) startTime = timestamp;
            let progress = (timestamp - startTime) / duration;
            if (progress > 1) progress = 1;
            let current = Math.floor(saldoAwal + (saldoAkhir - saldoAwal) * progress);
            saldoElem.textContent = formatRupiah(current);
            if (progress < 1) {
                requestAnimationFrame(animateSaldo);
            } else {
                saldoElem.textContent = formatRupiah(saldoAkhir);
            }
        }

        requestAnimationFrame(animateSaldo);
    });
</script>

</body>
</html>
