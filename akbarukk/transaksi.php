<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$sql = "SELECT t.*, b.nama AS nama_barang FROM transaksi t JOIN barang b ON t.barang_id = b.id ORDER BY t.tanggal DESC";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Transaksi</title>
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
  max-width:950px;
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

a{
  color:var(--accent);
  text-decoration:none;
  font-weight:600;
}
a:hover{
  text-shadow:0 0 6px rgba(0,234,255,0.35);
}

table{
  width:100%;
  border-collapse:collapse;
  margin-top:16px;
  background:rgba(0,0,0,0.2);
  border-radius:12px;
  overflow:hidden;
  border:1px solid var(--border-glass);
}

table th{
  background:rgba(0,234,255,0.08);
  color:var(--accent);
  font-family:"Orbitron",sans-serif;
  padding:12px 10px;
  border-bottom:1px solid var(--border-glass);
  font-size:14px;
  letter-spacing:0.5px;
}

table td{
  padding:10px;
  border-bottom:1px solid rgba(255,255,255,0.05);
  font-size:14px;
  color:#d5e8ff;
}

table tr:hover td{
  background:rgba(0,234,255,0.04);
}

table tr:last-child td{
  border-bottom:none;
}

@media(max-width:600px){
  table th, table td{ font-size:12px; padding:8px; }
  .container{ padding:20px; }
}

    </style>
</head>

<body>
    <div class="container">
        <h2>Daftar Transaksi</h2>
        <p><a href="index.php">Kembali</a></p>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>

                <th>Tanggal</th>
                <th>Barang</th>
                <th>Peminjam</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>
            <?php while ($row = $res->fetch_assoc()): ?>
                <tr>

                    <td><?= $row['tanggal'] ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($row['peminjam']) ?></td>
                    <td><?= $row['jenis'] ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= htmlspecialchars($row['catatan']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>