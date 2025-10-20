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
    <title>Ubah Tiket - Tiketin</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f9fc;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            background: white;
            margin: 60px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            width: 100%;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        a {
            display: inline-block;
            text-align: center;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Ubah Data Tiket</h2>
        <form method="POST" action="">
            <input type="text" name="nama_penumpang" value="<?= $d['nama_penumpang'] ?>" required>
            <input type="text" name="tujuan" value="<?= $d['tujuan'] ?>" required>
            <select name="kelas" required>
                <option value="<?= $d['kelas'] ?>"><?= $d['kelas'] ?></option>
                <option value="Ekonomi">Ekonomi</option>
                <option value="Bisnis">Bisnis</option>
                <option value="Eksekutif">Eksekutif</option>
            </select>
            <input type="number" name="jumlah_tiket" value="<?= $d['jumlah_tiket'] ?>" required>
            <input type="number" name="harga" value="<?= $d['harga'] ?>" required>
            <input type="date" name="tanggal" value="<?= $d['tanggal'] ?>" required>
            <button type="submit" name="ubah">Ubah</button>
        </form>
        <a href="index.php">Kembali</a>
    </div>

    <?php
    if (isset($_POST['ubah'])) {
        $nama = $_POST['nama_penumpang'];
        $tujuan = $_POST['tujuan'];
        $kelas = $_POST['kelas'];
        $jumlah = $_POST['jumlah_tiket'];
        $harga = $_POST['harga'];
        $tanggal = $_POST['tanggal'];

        mysqli_query($conn, "UPDATE tiket SET 
        nama_penumpang='$nama',
        tujuan='$tujuan',
        kelas='$kelas',
        jumlah_tiket='$jumlah',
        harga='$harga',
        tanggal='$tanggal'
        WHERE id='$id'");
        echo "<script>alert('Data berhasil diubah!'); window.location='index.php';</script>";
    }
    ?>
</body>

</html>
