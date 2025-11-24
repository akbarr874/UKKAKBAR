<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();


$result = $mysqli->query("SELECT * FROM barang ORDER BY created_at DESC");
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Inventaris Barang</title>
    <link rel="stylesheet">
    <style>
body {
    background: #0b1124;
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
    color: #d6e2ff;
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: 40px auto;
    background: rgba(18, 27, 54, 0.85);
    padding: 30px 40px;
    border-radius: 18px;
    border: 1px solid #00eaff;
    box-shadow: 0 0 25px rgba(0, 255, 255, 0.4);
    backdrop-filter: blur(6px);
}

h1 {
    text-align: center;
    color: #00eaff;
    font-family: 'Orbitron', sans-serif;
    text-shadow: 0 0 8px #00eaff;
}

a {
    color: #00eaff;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    color: #00c7d7;
    text-shadow: 0 0 8px #00eaff;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
    background: rgba(14, 22, 44, 0.6);
    color: #d6e2ff;
    border-radius: 12px;
    overflow: hidden;
}

th {
    background: #00eaff;
    color: #000;
    font-weight: bold;
    padding: 12px;
    font-size: 14px;
    text-shadow: none;
}

td {
    padding: 12px 10px;
    font-size: 14px;
    border-bottom: 1px solid rgba(0, 255, 255, 0.2);
}

tr:hover td {
    background: rgba(0, 255, 255, 0.05);
}

tr:last-child td {
    border-bottom: none;
}

td a {
    color: #00eaff;
    font-weight: 600;
}

td a:hover {
    color: #00c7d7;
    text-shadow: 0 0 6px #00eaff;
}

td span {
    opacity: 0.6;
}

p {
    font-size: 15px;
    margin-bottom: 10px;
}
    </style>
</head>

<body>
    <div class="container">
        <h1>Inventaris Barang</h1>
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['user_name']) ?> <br>

        </p>
        <p>
            <a href="barang_add.php">Tambah Barang</a> |
            <a href="transaksi.php">Lihat Transaksi</a> | <a href="logout.php">Logout</a>
        </p>

        <table border="1" cellpadding="6" cellspacing="0">
            <tr>

                <th>Kode</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Jumlah</th>
                <th>Tersedia</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>

                    <td><?= htmlspecialchars($row['kode']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= $row['tersedia'] ?></td>
                    <td><?= htmlspecialchars($row['lokasi']) ?></td>
                    <td>
                        <a href="barang_edit.php?id=<?= $row['id'] ?>">Edit</a> |
                        <a href="barang_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus barang?')">Hapus</a> |
                        <?php if ($row['tersedia'] > 0): ?>
                            <a href="pinjam.php?id=<?= $row['id'] ?>">Pinjam</a>
                        <?php else: ?>
                            <span style="color:gray">Kosong</span>
                        <?php endif; ?>
                        <?php if ($row['jumlah'] > $row['tersedia']): ?>
                            | <a href="kembalikan.php?id=<?= $row['id'] ?>">Kembalikan</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>