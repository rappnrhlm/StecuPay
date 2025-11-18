<?php
include 'koneksi.php';
$hasil = null;

if (isset($_GET['kode_rfid'])) {
    $kode_rfid = $_GET['kode_rfid'];

    $query = mysqli_query($conn, "
        SELECT s.nama, s.saldo
        FROM siswa s
        JOIN rfid_card r ON s.id_rfid = r.id_rfid
        WHERE r.kode_rfid='$kode_rfid'
    ");
    $hasil = mysqli_fetch_assoc($query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cek Saldo StecuPay</title>
<style>

    @import url('https://fonts.googleapis.com/css2?family=Alan+Sans:wght@300..900&family=BBH+Sans+Bogle&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lora:ital,wght@0,400..700;1,400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wdth,wght@0,75,100..900;1,75,100..900&display=swap');

    body {
        background-color: #f4f6f8;
        font-family: 'Poppins', sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
        margin: 0;
    }

    .card {
        background: white;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        width: 380px;
        text-align: center;

    }

    .card h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #333;
        font-weight: 1000;
    }

    input[type="text"] {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 15px;
        outline: none;
        box-sizing: border-box;
        transition: all 0.5s ease 0s;
    }
    input[type="text"]:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 4px #00aaff, 0 0 16px rgba(0, 170, 255, 0.4);
    }

    button {
        margin-top: 1rem;
        width: 100%;
        background-color: #0000ff;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.2s;
    }

    button:hover {
        background-color: #0056b3;
    }

    .hreftopup {
        text-decoration: none;
        list-style: none;
        color: #777;
    }

    p.small {
        margin-top: 10px;
        color: #777;
        font-size: 13px;
    }

    .modal {
        display: none;
        position: fixed;
        z-index: 10;
        left: 0; top: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.4);
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: white;
        padding: 1.5rem;
        border-radius: 10px;
        width: 300px;
        text-align: center;
        animation: pop 0.2s ease-in-out;
    }

    @keyframes pop {
        0% {
            opacity: 0;
            scale: 0.3;
        }
        60% {
            opacity: 1;
            scale: 1.1;
        }
        80% {
            scale: 0.95;
        }
        100% {
            scale: 1;
        }
    }

    @keyframes fadeIn {
        from {
                opacity: 0;
                transform: translateY(20px);
            }
        to {
                opacity: 1;
                transform: translateY(0);
            }
    }

    .modal button {
        background: #00ff00;
        margin-top: 1rem;
        color: #218838;
        /* font-weight: bold; */
    }

    .modal button:hover {
        background: #218838;
        color: white;
    }


    @media (max-width: 600px) {
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background-color: #f4f6f8;
        }

        .card {
            width: 100%;
            max-width: 330px;
            margin-top: auto;
            margin-bottom: auto;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        input[type="text"] {
            font-size: 14px;
            padding: 9px;
        }

        button {
            padding: 9px;
            font-size: 14px;
        }

        h2 {
            font-size: 18px;
            margin-bottom: 1rem;
        }

        .modal-content {
            width: 85%;
            max-width: 280px;
            padding: 1rem;
        }
    }



</style>
</head>
<body>
    <div class="card">
        <h2>Cek Saldo StecuPay</h2>
        <form method="GET" action="">
            <input type="text" name="kode_rfid" placeholder="Tap RFID Card atau ketik kode RFID" required>
            <button type="submit" style="font-family: 'Poppins';">Cek Saldo</button>
        </form>
        <p class="small">Tap your RFID CARD on scanner, or input it manually</p>
    </div>

    <div class="modal" id="saldoModal">
        <div class="modal-content">
            <?php if ($hasil): ?>
                <h4>Nama: <?= $hasil['nama'] ?></h4>
                <p>Saldo: <strong>Rp<?= number_format($hasil['saldo'], 0, ',', '.') ?></strong></p>
                <button onclick="closeModal()"><b>OK</b></button>
                <p><a href = "topup.php" class="hreftopup"><i>topup</i></a></p>
            <?php elseif (isset($_GET['kode_rfid'])): ?>
                <p class="text-danger">Kartu tidak terdaftar!</p>
                <button onclick="closeModal()">Tutup</button>
            <?php endif; ?>
        </div>
    </div>

<script>
    const modal = document.getElementById('saldoModal');

    <?php if ($hasil || isset($_GET['kode_rfid'])): ?>
        modal.style.display = 'flex';
    <?php endif; ?>

    function closeModal() {
        modal.style.display = 'none';
        window.location.href = "cek_saldo.php";
    }
</script>
</body>
</html>
