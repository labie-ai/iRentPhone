<?php
include 'koneksi.php';
include 'header.php';

$type = $_GET['type'] ?? 'all';

switch ($type) {
  case 'iphone': // Daftar Iphone
      $data  = $pdo->query('SELECT * FROM jenis_iphone')->fetchAll();
      $title = 'Laporan Jenis iPhone';
      break;

  case 'customer': // Daftar Pelanggan
      $data  = $pdo->query('SELECT * FROM data_pelanggan')->fetchAll();
      $title = 'Laporan Pelanggan';
      break;

  case 'price': // Daftar Harga 
      $data  = $pdo->query('
        SELECT nama_iphone, harga_perjam, harga_perhari, harga_perminggu 
        FROM jenis_iphone
      ')->fetchAll();
      $title = 'Laporan Harga iPhone';
      break;


  case 'rental_list': // Daftar Sewa 
      $data  = $pdo->query(
        'SELECT r.*, i.nama_iphone 
          FROM transaksi_sewa r
          JOIN jenis_iphone i ON i.id = r.iphone_id
          ORDER BY r.id DESC'
      )->fetchAll();
      $title = 'Laporan Daftar Sewa';
      break;

  default: // daftar transaksi 
      $data  = $pdo->query(
        'SELECT r.id, p.nama_pelanggan AS pelanggan, i.nama_iphone AS iphone,
                r.waktu_mulai_sewa, r.waktu_berakhir_sewa,
                CONCAT(r.durasi," ",r.tipe_durasi) AS durasi,
                r.total_harga AS total
         FROM transaksi_sewa r
         JOIN data_pelanggan p ON p.id = r.nama_pelanggan
         JOIN jenis_iphone i ON i.id = r.iphone_id
         ORDER BY r.id DESC'
      )->fetchAll();
      $title = 'Laporan Daftar Sewa';
}

?>
<h2><?= $title ?></h2>

<div class="no-print laporan-menu">
  <a href="?type=iphone" class="menu-btn btn-iphone">Jenis iPhone</a>
  <a href="?type=customer" class="menu-btn btn-customer">Pelanggan</a>
  <a href="?type=price" class="menu-btn btn-price">Harga</a>
  <a href="?type=rental_list" class="menu-btn btn-rental">Daftar Sewa</a>
</div>

<button class="print-btn" onclick="printPage()">Print</button>

<table border="1" cellpadding="8"> <!-- Tabel data laporan -->
<thead>
  <tr>
    <?php foreach (array_keys($data[0] ?? []) as $col): ?>
  <?php if (!in_array($col, ['id', 'iphone_id', 'gambar'])): ?>
    <th><?= ucwords(str_replace('_', ' ', $col)) ?></th>
  <?php endif; ?>
<?php endforeach; ?>

  </tr>
</thead>
<tbody>
  <?php foreach ($data as $row): ?>
    <tr>
      <?php foreach ($row as $key => $val): ?>
  <?php if (!in_array($key, ['id', 'iphone_id', 'gambar'])): ?>
    <td><?= htmlspecialchars($val) ?></td>
  <?php endif; ?>
<?php endforeach; ?>

    </tr>
  <?php endforeach; ?>
</tbody>
</table>

<?php include 'footer.php'; ?>
<style>
/* =====================
   MENU TEKS → TOMBOL
   ===================== */
.laporan-menu {
  display: flex;
  gap: 14px;
  margin-bottom: 15px;
  flex-wrap: wrap;
}

/* ini MEMAKSA <a> jadi tombol */
.laporan-menu a {
  display: inline-block;
  padding: 10px 18px;
  border-radius: 10px;
  text-decoration: none;
  font-size: 14px;
  font-weight: 600;
  color: #fff !important;
  cursor: pointer;
  transition: all 0.3s ease;
}

/* warna tombol */
.btn-iphone {
  background-color: #3498db;
}
.btn-customer {
  background-color: #9b59b6;
}
.btn-price {
  background-color: #f39c12;
}
.btn-rental {
  background-color: #2ecc71;
}

/* hover */
.laporan-menu a:hover {
  opacity: 0.9;
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

/* =====================
   TOMBOL PRINT
   ===================== */
.print-btn {
  padding: 10px 22px;
  background-color: #2c3e50;
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  margin-bottom: 15px;
  transition: all 0.3s ease;
}

.print-btn:hover {
  background-color: #1a252f;
  transform: translateY(-2px);
}

.print-btn:active {
  transform: scale(0.96);
}

/* =====================
   SAAT PRINT
   ===================== */
@media print {
  .laporan-menu,
  .print-btn,
  .no-print {
    display: none;
  }
}
</style>
