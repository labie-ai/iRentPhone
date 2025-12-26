<?php
include 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
  'SELECT r.*, i.nama_iphone, i.kapasitas_penyimpanan, i.warna 
   FROM transaksi_sewa r
   JOIN jenis_iphone i ON i.id = r.iphone_id
   WHERE r.id=?'
);
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
  echo "Data tidak ditemukan.";
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Struk Sewa iPhone</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      padding: 40px;
      background: #f4f4f4;
    }
    .struk-box {
      max-width: 500px;
      margin: auto;
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 20px;
      background: white;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      font-size: 15px;
    }
    td {
      padding: 6px 0;
    }
    .total {
      margin-top: 20px;
      font-weight: bold;
      font-size: 18px;
      text-align: right;
    }
    .footer {
      font-size: 12px;
      text-align: center;
      color: #777;
      margin-top: 30px;
    }
    .print-btn {
      display: block;
      margin: 30px auto 0;
      padding: 10px 20px;
      background: #3498db;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }
    @media print {
      .print-btn {
        display: none;
      }
    }
  </style>
</head>
<body>

<div class="struk-box">
  <h2>📄 Struk Sewa iPhone</h2>
  <table>
    <tr><td><strong>Pelanggan</strong></td><td>: <?= htmlspecialchars($data['nama_pelanggan']) ?></td></tr>
    <tr><td><strong>iPhone</strong></td><td>: <?= htmlspecialchars($data['nama_iphone']) ?></td></tr>
    <tr><td><strong>Warna</strong></td><td>: <?= htmlspecialchars($data['warna']) ?></td></tr>
    <tr><td><strong>Kapasitas</strong></td><td>: <?= htmlspecialchars($data['kapasitas_penyimpanan']) ?></td></tr>
    <tr><td><strong>Mulai</strong></td><td>: <?= $data['waktu_mulai_sewa'] ?></td></tr>
    <tr><td><strong>Selesai</strong></td><td>: <?= $data['waktu_berakhir_sewa'] ?></td></tr>
    <tr><td><strong>Durasi</strong></td><td>: <?= $data['durasi'].' '.$data['tipe_durasi'] ?></td></tr>
  </table>
  <a href="javascript:history.back()" class="back-btn">← Kembali</a>


  <div class="total">
    Total: Rp <?= number_format($data['total_harga'], 0, ',', '.') ?>
  </div>

  <button onclick="window.print()" class="print-btn">🖨️ Cetak Struk</button>

  <div class="footer">
    Terima kasih telah menyewa di iRentPhone
  </div>
</div>
<style>.back-btn {
  display: inline-block;
  margin-top: 20px;
  background: #bdc3c7;
  color: #2c3e50;
  text-decoration: none;
  padding: 8px 16px;
  border-radius: 6px;
  font-weight: 500;
  transition: background 0.3s;
  text-align: center;
}
.back-btn:hover {
  background: #95a5a6;
}
</style>
</body>
</html>
