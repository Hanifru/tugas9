<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM tiket WHERE id='$id'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Tiket - Tiketin</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f4f6;
            padding: 30px;
        }

        .ticket {
            width: 500px;
            background: white;
            border: 3px dashed #ff9800;
            border-radius: 12px;
            margin: auto;
            padding: 20px;
            text-align: left;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            color: #ff6600;
        }

        img {
            display: block;
            margin: auto;
            width: 100px;
        }

        hr {
            border: 1px dashed #ccc;
        }

        .details span {
            display: block;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .print-btn {
            display: block;
            margin: 20px auto;
            background: #ff5722;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        .print-btn:hover {
            background: #e64a19;
        }
    </style>
</head>

<body>

    <div class="ticket" id="ticket">
        <img src="https://1.bp.blogspot.com/-vHlWQBO2GeI/X9Gm3ApqxoI/AAAAAAAAHkA/D7v5HVcgLjsTFzHxAq1cEWas9NTRPmx7QCLcBGAsYHQ/w640-h350/logo-kai.png"
            alt="Logo KAI">
        <h2>Boarding Pass - Tiketin</h2>
        <hr>
        <div class="details">
            <span><b>Nama Penumpang:</b> <?= $d['nama_penumpang']; ?></span>
            <span><b>Tujuan:</b> <?= $d['tujuan']; ?></span>
            <span><b>Kelas:</b> <?= $d['kelas']; ?></span>
            <span><b>Jumlah Tiket:</b> <?= $d['jumlah_tiket']; ?></span>
            <span><b>Harga:</b> Rp <?= number_format($d['harga'], 0, ',', '.'); ?></span>
            <span><b>Tanggal:</b> <?= $d['tanggal']; ?></span>
            <span><b>Kode Tiket:</b> KAI-<?= rand(10000, 99999); ?></span>
        </div>
        <hr>
        <p style="text-align:center; font-size:13px;">Tunjukkan tiket ini saat check-in di stasiun. 🚉</p>
    </div>

    <button class="print-btn" onclick="window.print()">🖨 Cetak Tiket</button>

</body>

</html>
