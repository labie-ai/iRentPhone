<?php
/* --------------------------------------------------------------------------
   daftar-sewa.php – Manajemen transaksi sewa iPhone
   -------------------------------------------------------------------------- */
include 'koneksi.php';
include 'header.php';

/* ── Parameter & inisialisasi ───────────────────────────────────────────── */
$action = $_GET['action'] ?? '';          // edit | delete | ''
$id     = (int)($_GET['id'] ?? 0);        // id transaksi bila ada

$iphones   = $pdo->query('SELECT * FROM jenis_iphone')->fetchAll();
$customers = $pdo->query('SELECT * FROM data_pelanggan')->fetchAll();

/* ── Simpan transaksi (insert / update) ─────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* data pelanggan */
    $cust_id   = $_POST['pelanggan_id'];
    $cust_stmt = $pdo->prepare(
        'SELECT nama_pelanggan FROM data_pelanggan WHERE id=?'
    );
    $cust_stmt->execute([$cust_id]);
    $cust_name = $cust_stmt->fetchColumn() ?: '';

    /* data sewa */
    $iph   = $_POST['iphone_id'];
    $start = $_POST['waktu_mulai'];
    $end   = $_POST['waktu_selesai'];
    $dtype = $_POST['tipe_durasi'];                  // jam | hari | minggu
    $dur   = (int)$_POST['durasi'];

    /* hitung harga */
    $allowedCols = [
        'jam'    => 'harga_perjam',
        'hari'   => 'harga_perhari',
        'minggu' => 'harga_perminggu'
    ];
    $priceCol  = $allowedCols[$dtype] ?? 'harga_perhari';

    $stmtPrice = $pdo->prepare(
        "SELECT {$priceCol} AS harga FROM jenis_iphone WHERE id=?"
    );
    $stmtPrice->execute([$iph]);
    $unitPrice = (int)$stmtPrice->fetchColumn();
    $total     = $unitPrice * $dur;

    /* simpan */
    $data = [$cust_name, $iph, $start, $end, $dtype, $dur, $total];

    if (!empty($_POST['id'])) {          // UPDATE
        $sql  = 'UPDATE transaksi_sewa
                 SET nama_pelanggan=?, iphone_id=?, waktu_mulai_sewa=?,
                     waktu_berakhir_sewa=?, tipe_durasi=?, durasi=?, total_harga=?
                 WHERE id=?';
        $data[] = $_POST['id'];
    } else {                             // INSERT
        $sql  = 'INSERT INTO transaksi_sewa
                 (nama_pelanggan, iphone_id, waktu_mulai_sewa,
                  waktu_berakhir_sewa, tipe_durasi, durasi, total_harga)
                 VALUES (?,?,?,?,?,?,?)';
    }
    $pdo->prepare($sql)->execute($data);

    header('Location: daftar-sewa.php');
    exit;
}

/* ── Hapus transaksi ────────────────────────────────────────────────────── */
if ($action === 'delete' && $id) {
    $pdo->prepare('DELETE FROM transaksi_sewa WHERE id=?')->execute([$id]);
    header('Location: daftar-sewa.php');
    exit;
}

/* ── Ambil seluruh transaksi untuk ditampilkan ─────────────────────────── */
/* ── Ambil seluruh transaksi untuk ditampilkan + fitur pencarian ──────── */
$q = $_GET['q'] ?? '';
$rentals = [];

if (!empty($q)) {
    $stmt = $pdo->prepare(
        'SELECT r.*, i.nama_iphone
         FROM transaksi_sewa r
         JOIN jenis_iphone i ON i.id = r.iphone_id
         WHERE r.nama_pelanggan LIKE :q OR i.nama_iphone LIKE :q
         ORDER BY r.id DESC'
    );
    $stmt->execute(['q' => "%$q%"]);
    $rentals = $stmt->fetchAll();
} else {
    $rentals = $pdo->query(
        'SELECT r.*, i.nama_iphone
         FROM transaksi_sewa r
         JOIN jenis_iphone i ON i.id = r.iphone_id
         ORDER BY r.id DESC'
    )->fetchAll();
}


/* ── Data default untuk form (mode tambah) ─────────────────────────────── */
$edit = [
    'id'                 => '',
    'nama_pelanggan'     => '',
    'iphone_id'          => '',
    'waktu_mulai_sewa'   => date('Y-m-d H:i:s'),
    'waktu_berakhir_sewa'=> date('Y-m-d H:i:s'),
    'durasi'             => 1,
    'tipe_durasi'        => 'hari'
];

/* ── Jika mode edit, ambil data terkait ────────────────────────────────── */
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare('SELECT * FROM transaksi_sewa WHERE id=?');
    $stmt->execute([$id]);
    $edit = $stmt->fetch();
}
?>

<h2>Daftar Sewa</h2>
<button class="no-print" onclick="document.getElementById('form').style.display='block'">
  Tambah
</button>
<button class="print-btn" onclick="printPage()">Print</button>
<form method="get" style="margin-bottom: 1em;">
<div class="no-print">
  <input type="text" name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Cari pelanggan / iPhone..." />
  <button type="submit">Cari</button>
  <button type="reset" onclick="window.location.href='daftar-sewa.php'">Reset</button>
</div>
</form>

<table border="1" cellpadding="8">
<thead>
  <tr>
    <th>No</th><th>Pelanggan</th><th>iPhone</th>
    <th>Mulai</th><th>Selesai</th><th>Durasi</th><th>Total (Rp)</th>
    <th class="no-print">Aksi</th>
  </tr>
</thead>
<tbody>
<?php foreach ($rentals as $i => $r): ?>
  <tr>
    <td><?= $i + 1 ?></td>
    <td><?= htmlspecialchars($r['nama_pelanggan']) ?></td>
    <td><?= htmlspecialchars($r['nama_iphone']) ?></td>
    <td><?= $r['waktu_mulai_sewa'] ?></td>
    <td><?= $r['waktu_berakhir_sewa'] ?></td>
    <td><?= $r['durasi'].' '.$r['tipe_durasi'] ?></td>
    <td><?= number_format($r['total_harga']) ?></td>
    <td class="no-print">
      <a href="?action=edit&id=<?= $r['id'] ?>"  class="btn-edit">Edit</a>
      <a href="cetak-struk.php?id=<?= $r['id'] ?>" class="btn-struk" target="_blank">Struk</a>
      <a href="?action=delete&id=<?= $r['id'] ?>"
         class="btn-delete"
         onclick="return confirm('Yakin hapus transaksi ini?')">
         Hapus
      </a>
    </td>
  </tr>
<?php endforeach; ?>
</tbody>
</table>

<!-- ── Form Tambah / Edit ──────────────────────────────────────────────── -->
<div id="form" style="display: <?= ($action === 'edit' ? 'block' : 'none'); ?>; margin-top: 1em;">
  <h3><?= $action === 'edit' ? 'Edit' : 'Tambah' ?> Transaksi Sewa</h3>

  <form method="post">
    <input type="hidden" name="id" value="<?= htmlspecialchars($edit['id'] ?? '') ?>">

    <div style="margin-bottom: 12px;">
      <label for="pelanggan_id">Pelanggan:</label><br>
      <select id="pelanggan_id" name="pelanggan_id" required>
        <option value="">-pilih-</option>
        <?php foreach ($customers as $c): ?>
          <option value="<?= $c['id'] ?>" <?= ($edit['nama_pelanggan'] == $c['nama_pelanggan']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($c['nama_pelanggan']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div style="margin-bottom: 12px;">
      <label for="iphone_id">iPhone:</label><br>
      <select id="iphone_id" name="iphone_id" required>
        <option value="">-pilih-</option>
        <?php foreach ($iphones as $i): ?>
          <option value="<?= $i['id'] ?>" <?= ($edit['iphone_id'] == $i['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($i['nama_iphone']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div style="margin-bottom: 12px;">
      <label for="waktu_mulai">Waktu Mulai (Y-m-d H:i:s):</label><br>
      <input type="text" id="waktu_mulai" name="waktu_mulai" value="<?= htmlspecialchars($edit['waktu_mulai_sewa'] ?? '') ?>" required>
    </div>

    <div style="margin-bottom: 12px;">
      <label for="waktu_selesai">Waktu Selesai (Y-m-d H:i:s):</label><br>
      <input type="text" id="waktu_selesai" name="waktu_selesai" value="<?= htmlspecialchars($edit['waktu_berakhir_sewa'] ?? '') ?>" required>
    </div>

    <div style="margin-bottom: 12px;">
      <label>Durasi:</label><br>
      <input type="number" name="durasi" value="<?= htmlspecialchars($edit['durasi'] ?? '') ?>" min="1" required style="width: 80px;">
      <select name="tipe_durasi" style="margin-left: 8px;">
        <option value="jam" <?= ($edit['tipe_durasi'] ?? '') === 'jam' ? 'selected' : '' ?>>Jam</option>
        <option value="hari" <?= ($edit['tipe_durasi'] ?? '') === 'hari' ? 'selected' : '' ?>>Hari</option>
        <option value="minggu" <?= ($edit['tipe_durasi'] ?? '') === 'minggu' ? 'selected' : '' ?>>Minggu</option>
      </select>
    </div>

    <button type="submit" style="margin-right: 8px;">Simpan</button>
    <button type="button" onclick="document.getElementById('form').style.display='none'">Batal</button>
  </form>
</div>

<!-- ── Styling tombol ─────────────────────────────────────────── -->
<style>
  /* 🌟 Reset & General */
* {
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, sans-serif;
  background: #f9f9f9;
  margin: 0;
  padding: 20px;
  color: #2c3e50;
}

/* 🎯 Tombol Umum */
button,
.btn-edit, .btn-delete, .btn-struk,
form button[type="submit"], form button[type="reset"] {
  padding: 8px 16px;
  font-weight: 600;
  border-radius: 5px;
  border: none;
  cursor: pointer;
  user-select: none;
  transition: all 0.25s ease-in-out;
  text-decoration: none;
  display: inline-block;
  margin: 4px 2px;
}

/* 📘 Tombol Tambah */
button.no-print {
  background: #3498db;
  color: white;
  border: 1px solid #2980b9;
}
button.no-print:hover {
  background: #2980b9;
}

/* 💜 Tombol Print */
button.print-btn {
  background: #9b59b6;
  color: white;
  border: 1px solid #8e44ad;
}
button.print-btn:hover {
  background: #8e44ad;
}

/* ✅ Tombol Cari */
form button[type="submit"] {
  background: #2ecc71;
  color: white;
}
form button[type="submit"]:hover {
  background: #27ae60;
}

/* ⚪ Tombol Reset */
form button[type="reset"] {
  background: #95a5a6;
  color: white;
}
form button[type="reset"]:hover {
  background: #7f8c8d;
}

/* 🔧 Tombol Edit */
.btn-edit {
  background: #3498db;
  color: #fff;
  border: 1px solid #2980b9;
}
.btn-edit:hover {
  background: #2980b9;
}

/* 🔴 Tombol Hapus */
.btn-delete {
  background: #e74c3c;
  color: #fff;
  border: 1px solid #c0392b;
}
.btn-delete:hover {
  background: #c0392b;
}

/* 📄 Tombol Struk */
.btn-struk {
  background: #9b59b6;
  color: white;
  border: 1px solid #8e44ad;
}
.btn-struk:hover {
  background: #8e44ad;
}

/* 🧾 Input & Select Styling */
input[type="text"],
input[type="number"],
select {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 15px;
  margin-top: 4px;
  margin-bottom: 12px;
  transition: border-color 0.3s ease;
}
input:focus,
select:focus {
  border-color: #3498db;
  outline: none;
}

/* 🗂️ Table Styling */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  background: white;
  box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
}

th, td {
  padding: 10px 12px;
  border: 1px solid #ddd;
  font-size: 14px;
}

th {
  background: #34495e;
  color: white;
  text-align: left;
}

tr:nth-child(even) {
  background: #f4f6f9;
}

tr:hover {
  background: #eef5fb;
}

/* 🖨️ Hide saat print */
@media print {
  .no-print,
  .print-btn {
    display: none !important;
  }
}

</style>

<?php include 'footer.php'; ?>

