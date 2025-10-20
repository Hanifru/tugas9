<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama_penumpang = $_POST['nama_penumpang'];
    $tujuan = $_POST['tujuan'];
    $kelas = $_POST['kelas'];
    $jumlah_tiket = $_POST['jumlah_tiket'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal'];

    $query = "INSERT INTO tiket (nama_penumpang, tujuan, kelas, jumlah_tiket, harga, tanggal)
              VALUES ('$nama_penumpang', '$tujuan', '$kelas', '$jumlah_tiket', '$harga', '$tanggal')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                alert('✅ Tiket berhasil ditambahkan!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Gagal menambahkan tiket: " . mysqli_error($conn) . "');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tiket | Tiketin</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffffff, #f2f6ff);
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .logo {
            margin-top: 30px;
            width: 160px;
            animation: float 3s ease-in-out infinite;
        }

        h2 {
            margin-top: 15px;
            font-size: 28px;
            color: #003b88;
            animation: fadeIn 1s ease;
        }

        form {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 400px;
            animation: slideUp 0.8s ease;
        }

        input,
        select,
        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        input:focus,
        select:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }

        button {
            background-color: #003b88;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        a {
            text-decoration: none;
            color: #003b88;
            margin-top: 15px;
            display: inline-block;
            transition: 0.3s;
        }

        a:hover {
            text-decoration: underline;
            transform: scale(1.05);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }
    </style>
</head>

<body>
    <img src="https://1.bp.blogspot.com/-vHlWQBO2GeI/X9Gm3ApqxoI/AAAAAAAAHkA/D7v5HVcgLjsTFzHxAq1cEWas9NTRPmx7QCLcBGAsYHQ/w640-h350/logo-kai.png"
        alt="Logo KAI" class="logo">

    <h2>Tambah Tiket Baru</h2>

    <form method="POST">
        <input type="text" name="nama_penumpang" placeholder="Nama Penumpang" required>
        <input type="text" name="tujuan" placeholder="Tujuan (misal: Jakarta - Surabaya)" required>
        <select name="kelas" required>
            <option value="">-- Pilih Kelas --</option>
            <option value="Ekonomi">Ekonomi</option>
            <option value="Bisnis">Bisnis</option>
            <option value="Eksekutif">Eksekutif</option>
        </select>
        <input type="number" name="jumlah_tiket" placeholder="Jumlah Tiket" required>
        <input type="number" name="harga" placeholder="Harga per Tiket (Rp)" required>
        <input type="date" name="tanggal" required>
        <button type="submit" name="submit">Tambah Tiket</button>
    </form>

    <a href="index.php">⬅ Kembali ke Daftar Tiket</a>
</body>

</html>
