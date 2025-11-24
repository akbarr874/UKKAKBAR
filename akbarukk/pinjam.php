<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) die('Barang tidak ditemukan.');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peminjam = trim($_POST['peminjam']);
    $jumlah = (int)$_POST['jumlah'];
    $catatan = trim($_POST['catatan']);

    if ($peminjam === '' || $jumlah <= 0) $error = 'Isi peminjam dan jumlah dengan benar.';
    elseif ($jumlah > $data['tersedia']) $error = 'Jumlah melebihi stok tersedia.';
    else {

        $stmt = $mysqli->prepare("INSERT INTO transaksi (barang_id, peminjam, jenis, jumlah, catatan) VALUES (?, ?, 'pinjam', ?, ?)");
        $stmt->bind_param('isds', $id, $peminjam, $jumlah, $catatan);
        $stmt = $mysqli->prepare("INSERT INTO transaksi (barang_id, peminjam, jenis, jumlah, catatan) VALUES (?, ?, 'pinjam', ?, ?)");
        $stmt->bind_param('isis', $id, $peminjam, $jumlah, $catatan);

        if ($stmt->execute()) {
            $stmt2 = $mysqli->prepare("UPDATE barang SET tersedia = tersedia - ? WHERE id = ?");
            $stmt2->bind_param('ii', $jumlah, $id);
            $stmt2->execute();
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
    <title>Pinjam Barang</title>
    <style>
:root{
  --bg:#0b1124;
  --card:#121b36cc;
  --accent:#00eaff;
  --accent2:#00c7d7;
  --muted:#9ddcff;
  --border-glass:rgba(0,234,255,0.15);
}

body{
  margin:0;
  padding:40px 0;
  background:linear-gradient(180deg,#060816 0%, var(--bg) 80%);
  font-family:"Segoe UI",Roboto,Arial,sans-serif;
  color:#e2eeff;
  display:flex;
  justify-content:center;
}

.container{
  background:var(--card);
  padding:28px 30px;
  width:90%;
  max-width:600px;
  border-radius:16px;
  border:1px solid var(--border-glass);
  box-shadow:0 8px 30px rgba(0,0,0,0.6), 0 0 25px rgba(0,234,255,0.08) inset;
  backdrop-filter:blur(6px);
}

h2{
  margin-top:0;
  text-align:center;
  color:var(--accent);
  font-family:"Orbitron",sans-serif;
  letter-spacing:1px;
  text-shadow:0 0 8px rgba(0,234,255,0.3);
}

.error{
  background:rgba(255,0,0,0.12);
  border-left:3px solid red;
  padding:10px;
  border-radius:6px;
  margin-bottom:15px;
  color:#ffb5b5;
}

label{
  display:block;
  margin:10px 0 4px;
  font-weight:600;
  color:var(--muted);
}

input, textarea{
  width:100%;
  padding:10px;
  border-radius:10px;
  border:1px solid var(--border-glass);
  background:rgba(255,255,255,0.04);
  color:#e8f7ff;
  font-size:14px;
  transition:0.2s;
}

input:focus, textarea:focus{
  outline:none;
  border-color:var(--accent);
  box-shadow:0 0 6px rgba(0,234,255,0.3);
}

button{
  margin-top:10px;
  width:100%;
  padding:12px;
  border:none;
  border-radius:10px;
  background:var(--accent);
  color:#000;
  font-weight:bold;
  font-size:15px;
  cursor:pointer;
  transition:0.25s;
  font-family:"Orbitron",sans-serif;
  letter-spacing:1px;
}

button:hover{
  background:var(--accent2);
  box-shadow:0 0 10px rgba(0,234,255,0.5);
}

a{
  color:var(--accent);
  text-decoration:none;
  font-weight:600;
}
a:hover{
  text-shadow:0 0 6px rgba(0,234,255,0.35);
}

@media(max-width:600px){
  .container{ padding:22px; }
}

    </style>
</head>

<body>
    <div class="container">
        <h2>Pinjam: <?= htmlspecialchars($data['nama']) ?></h2>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <p>Stok tersedia: <?= $data['tersedia'] ?></p>
        <form method="post">
            <label>Nama Peminjam</label><br>
            <input type="text" name="peminjam" required><br>
            <label>Jumlah</label><br>
            <input type="number" name="jumlah" value="1" min="1" max="<?= $data['tersedia'] ?>" required><br>
            <label>Catatan</label><br>
            <textarea name="catatan"></textarea><br><br>
            <button type="submit">Pinjam</button>
        </form>
        <p><a href="index.php">Kembali</a></p>
    </div>
</body>

</html>