<?php
include 'koneksi.php';
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
  'SELECT r.*, p.nama_pelanggan, p.nomor_wa, i.nama_iphone
   FROM transaksi_sewa r
   JOIN data_pelanggan p ON p.id = r.pelanggan_id
   JOIN jenis_iphone i ON i.id = r.iphone_id
   WHERE r.id = ?'
);
$stmt->execute([$id]);
$r = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Struk Rental</title>
</head>
<body onload="window.print()" style="font-family:Arial">
<h2>Struk Rental iPhone</h2><hr>
<table>
<tr><td>Pelanggan</td><td>: <?= htmlspecialchars($r['nama_pelanggan']) ?></td></tr>
<tr><td>Telepon</td> <td>: <?= htmlspecialchars($r['nomor_wa']) ?></td></tr>
<tr><td>iPhone</td>  <td>: <?= htmlspecialchars($r['nama_iphone']) ?></td></tr>
<tr><td>Mulai</td>   <td>: <?= $r['waktu_mulai_sewa'] ?></td></tr>
<tr><td>Selesai</td> <td>: <?= $r['waktu_berakhir_sewa'] ?></td></tr>
<tr><td>Durasi</td>  <td>: <?= $r['durasi'] . ' ' . $r['tipe_durasi'] ?></td></tr>
<tr><td>Total</td>   <td>: Rp <?= number_format($r['total_harga'], 2) ?></td></tr>
</table>
<p>Terima kasih telah menggunakan layanan kami.</p>
</body>
</html>

