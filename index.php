<?php
include 'koneksi.php';
$tiket = mysqli_query($conn, "SELECT * FROM tiket");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiketin - Penjualan Tiket KAI</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f9fc;
            margin: 0;
            padding: 0;
            animation: fadeIn 1s ease;
        }

        header {
            background: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        header img {
            width: 120px;
            animation: floatLogo 3s ease-in-out infinite;
        }

        @keyframes floatLogo {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        h1 {
            margin: 10px 0 0 0;
            color: #333;
        }

        .container {
            width: 90%;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #ff6600;
            color: white;
        }

        tr:hover {
            background: #f2f2f2;
            transition: 0.3s;
        }

        a {
            text-decoration: none;
            color: white;
            background: #007bff;
            padding: 6px 12px;
            border-radius: 6px;
            transition: 0.3s;
        }

        a:hover {
            background: #0056b3;
        }

        .add-btn {
            background: #28a745;
            padding: 10px 20px;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            margin-bottom: 20px;
            display: inline-block;
        }

        .add-btn:hover {
            background: #218838;
        }

        .tiket-detail {
            display: none;
            margin-top: 30px;
            background: linear-gradient(135deg, #ff9800, #ffb74d);
            padding: 20px;
            border-radius: 12px;
            color: #222;
            animation: slideUp 0.8s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .tiket-detail h3 {
            margin-top: 0;
        }

        .ticket-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
            margin-top: 10px;
            font-size: 15px;
            color: #333;
        }

        .ticket-box span {
            display: block;
            margin-bottom: 5px;
        }

        .cetak-btn {
            background: #ff5722;
            padding: 10px 20px;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            display: inline-block;
            margin-top: 15px;
        }

        .cetak-btn:hover {
            background: #e64a19;
        }
    </style>
</head>

<body>

    <header>
        <img src="https://1.bp.blogspot.com/-vHlWQBO2GeI/X9Gm3ApqxoI/AAAAAAAAHkA/D7v5HVcgLjsTFzHxAq1cEWas9NTRPmx7QCLcBGAsYHQ/w640-h350/logo-kai.png"
            alt="Logo KAI">
        <h1>Tiketin - Penjualan Tiket KAI</h1>
    </header>

    <div class="container">
        <a href="tambah.php" class="add-btn">+ Tambah Tiket</a>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Penumpang</th>
                <th>Tujuan</th>
                <th>Kelas</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            foreach ($tiket as $row) {
                echo "
            <tr>
                <td>$no</td>
                <td>{$row['nama_penumpang']}</td>
                <td>{$row['tujuan']}</td>
                <td>{$row['kelas']}</td>
                <td>{$row['jumlah_tiket']}</td>
                <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                <td>{$row['tanggal']}</td>
                <td>
                    <a href='#' onclick='showTicket(" . json_encode($row) . ")'>Lihat</a> |
                    <a href='ubah.php?id={$row['id']}'>Ubah</a> |
                    <a href='hapus.php?id={$row['id']}' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a>
                </td>
            </tr>";
                $no++;
            }
            ?>
        </table>

        <div class="tiket-detail" id="tiketDetail">
            <h3>🎫 Detail Tiket Penumpang</h3>
            <div class="ticket-box">
                <span><b>Nama Penumpang:</b> <span id="d_nama"></span></span>
                <span><b>Tujuan:</b> <span id="d_tujuan"></span></span>
                <span><b>Kelas:</b> <span id="d_kelas"></span></span>
                <span><b>Jumlah Tiket:</b> <span id="d_jumlah"></span></span>
                <span><b>Harga:</b> Rp <span id="d_harga"></span></span>
                <span><b>Tanggal Keberangkatan:</b> <span id="d_tanggal"></span></span>
                <hr>
                <span><b>Kode Tiket:</b> <span id="d_kode"></span></span>
                <span><b>Status:</b> ✅ Terverifikasi</span>
                <a id="printLink" class="cetak-btn" target="_blank">Cetak Tiket</a>
            </div>
        </div>
    </div>

    <script>
        function showTicket(data) {
            document.getElementById("tiketDetail").style.display = "block";
            document.getElementById("d_nama").innerText = data.nama_penumpang;
            document.getElementById("d_tujuan").innerText = data.tujuan;
            document.getElementById("d_kelas").innerText = data.kelas;
            document.getElementById("d_jumlah").innerText = data.jumlah_tiket;
            document.getElementById("d_harga").innerText = new Intl.NumberFormat('id-ID').format(data.harga);
            document.getElementById("d_tanggal").innerText = data.tanggal;
            let kode = "KAI-" + Math.floor(Math.random() * 100000);
            document.getElementById("d_kode").innerText = kode;

            document.getElementById("printLink").href = "cetak_tiket.php?id=" + data.id;

            document.getElementById("tiketDetail").scrollIntoView({ behavior: 'smooth' });
        }
    </script>

</body>

</html>
