<?php
include 'koneksi.php';
include 'header.php';

$act = $_GET['act'] ?? '';
$id  = (int)($_GET['id'] ?? 0);
$search = $_GET['search'] ?? '';

/* ── SIMPAN ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $data = [
    $_POST['nama_iphone'],
    $_POST['kapasitas_penyimpanan'],
    $_POST['warna'],
    $_POST['harga_perjam'],
    $_POST['harga_perhari'],
    $_POST['harga_perminggu'],
    $_POST['gambar'] // URL gambar iPhone
  ];

  if ($_POST['id']) { // UPDATE
    $data[] = $_POST['id'];
    $sql = 'UPDATE jenis_iphone SET
              nama_iphone=?, kapasitas_penyimpanan=?, warna=?,
              harga_perjam=?, harga_perhari=?, harga_perminggu=?, gambar=?
            WHERE id=?';
  } else { // INSERT
    $sql = 'INSERT INTO jenis_iphone
              (nama_iphone, kapasitas_penyimpanan, warna,
               harga_perjam, harga_perhari, harga_perminggu, gambar)
            VALUES (?, ?, ?, ?, ?, ?, ?)';
  }

  $pdo->prepare($sql)->execute($data);
  header('Location: iphone.php');
  exit;
}

/* ── HAPUS ── */
if ($act === 'del' && $id) {
  $pdo->prepare('DELETE FROM jenis_iphone WHERE id=?')->execute([$id]);
  header('Location: iphone.php');
  exit;
}

/* ── LIST dengan PENCARIAN ── */
$sql = 'SELECT * FROM jenis_iphone';
if (!empty($search)) {
    $sql .= ' WHERE nama_iphone LIKE ? OR warna LIKE ?';
}
$sql .= ' ORDER BY nama_iphone';

$stmt = $pdo->prepare($sql);
$stmt->execute(!empty($search) ? ["%$search%", "%$search%"] : []);
$list = $stmt->fetchAll();
?>

<h2>Data Jenis iPhone</h2>

<!-- Pencarian -->
<form method="GET">
    <input type="text" name="search" placeholder="Cari nama iPhone atau warna..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    <button type="submit">Cari</button>
</form>


<!-- Grid Katalog -->
<div class="catalog-container">
  <?php foreach($list as $r): ?>
  <div class="catalog-item">
    <img src="<?= htmlspecialchars($r['gambar']) ?>" alt="<?= htmlspecialchars($r['nama_iphone']) ?>" class="iphone-img">
    <h3><?= htmlspecialchars($r['nama_iphone']) ?></h3>
    <p><strong>Kapasitas:</strong> <?= htmlspecialchars($r['kapasitas_penyimpanan']) ?></p>
    <p><strong>Warna:</strong> <?= htmlspecialchars($r['warna']) ?></p>
  <p><strong>Harga:</strong></p>
  <ul> 
    <li>Rp <?= number_format($r['harga_perjam']) ?>/Jam</li> 
    <li>Rp <?= number_format($r['harga_perhari']) ?>/Hari</li> 
    <li>Rp <?= number_format($r['harga_perminggu']) ?>/Minggu</li> 
  </ul>

    <div class="actions">
      <a href="?act=edit&id=<?= $r['id'] ?>" class="btn-edit">Edit</a>
      <a href="?act=del&id=<?= $r['id'] ?>" onclick="return konfirmasi()" class="btn-delete">Hapus</a>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- ── FORM TAMBAH / EDIT ── -->
<?php
$frm = [
  'nama_iphone' => '',
  'kapasitas_penyimpanan' => '',
  'warna' => '',
  'harga_perjam' => '',
  'harga_perhari' => '',
  'harga_perminggu' => '',
  'gambar' => ''
];

if ($act === 'edit' && $id) {
  $stmt = $pdo->prepare('SELECT * FROM jenis_iphone WHERE id=?');
  $stmt->execute([$id]);
  $frm = $stmt->fetch() ?: $frm;
}
?>
<div id="f" style="display:<?= ($act === 'edit') ? 'block' : 'none' ?>;">
<h3><?= ($act === 'edit') ? 'Edit' : 'Tambah' ?> iPhone</h3>
<form method="post">
  <input type="hidden" name="id" value="<?= $frm['id'] ?? '' ?>">
  <label>Nama iPhone</label><br>
  <input name="nama_iphone" required value="<?= htmlspecialchars($frm['nama_iphone']) ?>"><br>

  <label>Kapasitas Penyimpanan</label><br>
  <input name="kapasitas_penyimpanan" required value="<?= htmlspecialchars($frm['kapasitas_penyimpanan']) ?>"><br>

  <label>Warna</label><br>
  <input name="warna" value="<?= htmlspecialchars($frm['warna']) ?>"><br>

  <label>Harga per Jam</label><br>
  <input type="number" name="harga_perjam" required value="<?= $frm['harga_perjam'] ?>"><br>

  <label>Harga per Hari</label><br>
  <input type="number" name="harga_perhari" required value="<?= $frm['harga_perhari'] ?>"><br>

  <label>Harga per Minggu</label><br>
  <input type="number" name="harga_perminggu" required value="<?= $frm['harga_perminggu'] ?>"><br>



  <button type="submit">Simpan</button>
  <button type="button" onclick="document.getElementById('f').style.display='none'">Batal</button>
</form>
</div>

<?php include 'footer.php'; ?>

<!-- CSS untuk Grid Katalog -->
<style>
  .catalog-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 16px;
      padding: 16px;
  }

  .catalog-item {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 16px;
      text-align: center;
  }

  .iphone-img {
      width: 100%;
      max-width: 200px;
      border-radius: 8px;
      box-shadow: 2px 2px 8px rgba(0,0,0,0.1);
      object-fit: cover;
  }
</style>

<style>
/* =====================
   TOMBOL UMUM
   ===================== */
button,
.btn-edit,
.btn-delete {
  display: inline-block;
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
  border: none;
  transition: all 0.3s ease;
}

/* =====================
   TOMBOL CARI
   ===================== */
form button[type="submit"] {
  background-color: #3498db;
  color: #fff;
}

form button[type="submit"]:hover {
  background-color: #2980b9;
  transform: translateY(-1px);
}

/* =====================
   TOMBOL EDIT
   ===================== */
.btn-edit {
  background-color: #f1c40f;
  color: #000;
}

.btn-edit:hover {
  background-color: #d4ac0d;
  transform: translateY(-2px);
}

/* =====================
   TOMBOL HAPUS
   ===================== */
.btn-delete {
  background-color: #e74c3c;
  color: #fff;
}

.btn-delete:hover {
  background-color: #c0392b;
  transform: translateY(-2px);
}

/* =====================
   TOMBOL SIMPAN
   ===================== */
#f button[type="submit"] {
  background-color: #2ecc71;
  color: #fff;
}

#f button[type="submit"]:hover {
  background-color: #27ae60;
  transform: translateY(-1px);
}

/* =====================
   TOMBOL BATAL
   ===================== */
#f button[type="button"] {
  background-color: #95a5a6;
  color: #fff;
}

#f button[type="button"]:hover {
  background-color: #7f8c8d;
  transform: translateY(-1px);
}

/* =====================
   POSISI TOMBOL EDIT & HAPUS
   ===================== */
.actions {
  display: flex;
  justify-content: center;
  gap: 8px;
  margin-top: 10px;
}
</style>
