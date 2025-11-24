<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$data = $res->fetch_assoc()) {
    die("Barang tidak ditemukan.");
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $jumlah = (int)$_POST['jumlah'];
    $lokasi = trim($_POST['lokasi']);
    $kode = trim($_POST['kode']);

    $selisih = $jumlah - $data['jumlah'];
    $tersedia = $data['tersedia'] + $selisih;
    if ($tersedia < 0) $tersedia = 0;

    $stmt = $mysqli->prepare("UPDATE barang SET nama=?, deskripsi=?, jumlah=?, tersedia=?, lokasi=?, kode=? WHERE id=?");
    $stmt->bind_param('ssiissi', $nama, $deskripsi, $jumlah, $tersedia, $lokasi, $kode, $id);
    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        $error = "Gagal update: " . $mysqli->error;
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit Barang</title>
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
    font-size: 14px;
    font-weight: 600;
    color: #9ddcff;
}

input[type="text"],
input[type="number"],
textarea {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    margin-bottom: 18px;
    background: #0e1a33;
    border: 1px solid #009fb3;
    border-radius: 8px;
    color: #d6e2ff;
    font-size: 14px;
    outline: none;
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
    width: 100%;
    padding: 12px;
    background: #00eaff;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
    color: #000;
}

button:hover {
    background: #00c7d7;
    box-shadow: 0 0 12px #00eaff;
}

.error {
    background: #ff0033;
    color: #fff;
    padding: 10px;
    text-align: center;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
}

a {
    color: #00eaff;
    font-weight: bold;
    text-decoration: none;
}

a:hover {
    color: #00c7d7;
    text-shadow: 0 0 6px #00eaff;
}

p {
    text-align: center;
    margin-top: 15px;
}

    </style>
</head>

<body>
    <div class="container">
        <h2>Edit Barang</h2>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post">
            <label>Nama</label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required><br>
            <label>Kode</label><br>
            <input type="text" name="kode" value="<?= htmlspecialchars($data['kode']) ?>"><br>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi"><?= htmlspecialchars($data['deskripsi']) ?></textarea><br>
            <label>Jumlah (total)</label><br>
            <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" min="0" required><br>
            <label>Lokasi</label><br>
            <input type="text" name="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>"><br><br>
            <button type="submit">Update</button>
        </form>
        <p><a href="index.php">Kembali</a></p>
    </div>
</body>

</html>