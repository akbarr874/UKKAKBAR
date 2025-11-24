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
    else {
        $stmt = $mysqli->prepare("INSERT INTO transaksi (barang_id, peminjam, jenis, jumlah, catatan) VALUES (?, ?, 'kembali', ?, ?)");
        $stmt->bind_param('isis', $id, $peminjam, $jumlah, $catatan);
        if ($stmt->execute()) {
            $stmt2 = $mysqli->prepare("UPDATE barang SET tersedia = LEAST(jumlah, tersedia + ?) WHERE id = ?");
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
    <title>Kembalikan Barang</title>
    <style>
:root{
  --bg:#0b1124;
  --card:#121b36cc;
  --accent:#00eaff;
  --accent-2:#00c7d7;
  --muted:#9ddcff;
  --glass-border: rgba(0,234,255,0.14);
  --input-bg:#0e1a33;
  --danger:#ff0033;
}

* { box-sizing: border-box; }

body {
  margin:0;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  background: linear-gradient(180deg, #060816 0%, var(--bg) 80%);
  font-family: "Segoe UI", Roboto, Arial, sans-serif;
  color: #d6e2ff;
  -webkit-font-smoothing:antialiased;
}

.container{
  width: 420px;
  max-width: calc(100% - 40px);
  background: var(--card);
  padding: 34px;
  border-radius: 16px;
  border: 1px solid var(--glass-border);
  box-shadow: 0 8px 30px rgba(0,0,0,0.6), 0 0 30px rgba(0,234,255,0.06) inset;
  backdrop-filter: blur(6px) saturate(120%);
}

h2 {
  margin:0 0 18px 0;
  text-align:center;
  color: var(--accent);
  font-family: "Orbitron", sans-serif;
  font-size: 20px;
  letter-spacing: 0.6px;
  text-shadow: 0 0 8px rgba(0,234,255,0.25);
}

.container small {
  display:block;
  text-align:center;
  margin-bottom:14px;
  color:var(--muted);
  font-size:13px;
}

label {
  display:block;
  font-size:13px;
  color: var(--muted);
  margin-bottom:6px;
  font-weight:600;
}

input[type="text"],
input[type="number"],
textarea {
  width:100%;
  padding:11px 12px;
  border-radius:10px;
  border:1px solid rgba(0,160,179,0.12);
  background: var(--input-bg);
  color: #e8f2ff;
  font-size:14px;
  margin-bottom:16px;
  outline:none;
  transition: box-shadow .18s ease, border-color .18s ease, transform .12s ease;
  resize:vertical;
  min-height:38px;
}

textarea { min-height:90px; }

input:focus, textarea:focus {
  border-color: var(--accent);
  box-shadow: 0 0 14px rgba(0,234,255,0.12);
  transform: translateY(-1px);
}

.button-row{
  display:flex;
  gap:10px;
  justify-content:space-between;
  align-items:center;
}

button {
  cursor:pointer;
  border:0;
  padding:11px 14px;
  border-radius:10px;
  font-weight:700;
  font-size:14px;
  transition: transform .12s ease, box-shadow .12s ease;
  box-shadow: 0 6px 18px rgba(0,0,0,0.45);
}

button[type="submit"]{
  background: linear-gradient(180deg, var(--accent) 0%, var(--accent-2) 100%);
  color:#001219;
  flex: 1 1 auto;
}

button[type="submit"]:hover{
  transform: translateY(-3px);
  box-shadow: 0 14px 30px rgba(0,199,215,0.12), 0 6px 20px rgba(0,0,0,0.55);
}

button.secondary{
  background: transparent;
  color: var(--accent);
  border: 1px solid rgba(0,234,255,0.14);
  flex: 1 1 auto;
}

button.secondary:hover{
  background: rgba(0,234,255,0.03);
  transform: translateY(-2px);
}

a.btn-link {
  display:inline-block;
  text-align:center;
  padding:10px 12px;
  border-radius:8px;
  color:var(--accent);
  text-decoration:none;
}

.error{
  background: linear-gradient(90deg, #ff4d5a, #ff1f3a);
  color:#fff;
  padding:10px 12px;
  border-radius:10px;
  margin-bottom:14px;
  font-weight:600;
  text-align:center;
  box-shadow: 0 6px 18px rgba(255,0,70,0.08);
  font-size:14px;
}

.container p a {
  color: var(--muted);
  text-decoration:none;
  font-weight:600;
}
.container p a:hover{
  color: var(--accent);
  text-shadow: 0 0 6px rgba(0,234,255,0.12);
}

@media (max-width:460px){
  .container{ padding:22px; border-radius:12px; }
  h2{ font-size:18px; }
  input, textarea { font-size:13px; padding:10px; }
}

    </style>
</head>

<body>
    <div class="container">
        <h2>Kembalikan: <?= htmlspecialchars($data['nama']) ?></h2>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post">
            <label>Nama Pengembali (atau nama peminjam)</label><br>
            <input type="text" name="peminjam" required><br>
            <label>Jumlah yang Dikembalikan</label><br>
            <input type="number" name="jumlah" value="1" min="1" required><br>
            <label>Catatan</label><br>
            <textarea name="catatan"></textarea><br><br>
            <button type="submit">Kembalikan</button>
        </form>
        <p><a href="index.php">Kembali</a></p>
    </div>
</body>

</html>