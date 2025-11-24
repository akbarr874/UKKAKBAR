<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $jumlah = (int)$_POST['jumlah'];
    $lokasi = trim($_POST['lokasi']);
    $kode = trim($_POST['kode']);

    if ($nama === '' || $jumlah < 0) $error = 'Nama dan jumlah harus diisi dengan benar.';
    else {
        $tersedia = $jumlah;
        $stmt = $mysqli->prepare("INSERT INTO barang (nama, deskripsi, jumlah, tersedia, lokasi, kode) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssiiss', $nama, $deskripsi, $jumlah, $tersedia, $lokasi, $kode);
        if ($stmt->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $error = "Gagal menyimpan: " . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet">
    <style>
body {
    background: #0b1124;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: #d6e2ff;
}

.container {
    width: 420px;
    background: rgba(18, 27, 54, 0.85);
    padding: 35px 40px;
    border-radius: 18px;
    border: 1px solid #00eaff;
    box-shadow: 0 0 25px rgba(0, 255, 255, 0.4);
    backdrop-filter: blur(6px);
}

h2 {
    text-align: center;
    color: #00eaff;
    text-shadow: 0 0 8px #00eaff;
    font-family: 'Orbitron', sans-serif;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-size: 14px;
    font-weight: 600;
    color: #9ddcff;
}

input[type="text"],
input[type="number"],
textarea {
    width: 100%;
    padding: 12px;
    background: #0e1a33;
    border: 1px solid #009fb3;
    border-radius: 8px;
    font-size: 14px;
    color: #d6e2ff;
    outline: none;
    margin-bottom: 18px;
    transition: 0.3s;
}

textarea {
    height: 80px;
    resize: none;
}

input:focus,
textarea:focus {
    border-color: #00eaff;
    box-shadow: 0 0 10px #00eaff;
}

button {
    padding: 12px;
    width: 48%;
    background: #00eaff

    </style>
</head>

<body>
    <div class="container">
        <h2>Tambah Barang</h2>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post">
            <label>Nama Barang</label><br>
            <input type="text" name="nama" required><br>
            <label>Kode (unik)</label><br>
            <input type="text" name="kode"><br>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi"></textarea><br>
            <label>Jumlah</label><br>
            <input type="number" name="jumlah" value="1" min="0" required><br>
            <label>Lokasi</label><br>
            <input type="text" name="lokasi"><br><br>
            <button type="submit">Simpan</button>
            <button type="submit" onclick="window.location.href='index.php'">Kembali</button>
        </form>

    </div>
</body>

</html>