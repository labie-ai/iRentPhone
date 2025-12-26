<?php
include 'koneksi.php';
include 'header.php';

$action = $_GET['action'] ?? '';
$id     = (int)($_GET['id'] ?? 0);

/* Simpan atau update pelanggan */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [$_POST['nama_pelanggan'], $_POST['no_nik'], $_POST['email'], $_POST['nomor_wa']];

    if ($_POST['id']) {   // Update data pelanggan
        $data[] = $_POST['id'];
        $pdo->prepare('UPDATE data_pelanggan SET nama_pelanggan=?, no_nik=?, email=?, nomor_wa=? WHERE id=?')->execute($data);
    } else {              // Tambah data pelanggan
        $pdo->prepare('INSERT INTO data_pelanggan(nama_pelanggan, no_nik, email, nomor_wa) VALUES(?,?,?,?)')->execute($data);
    }
    header('Location: pelanggan.php'); exit;
}

/* Hapus pelanggan */
if ($action === 'delete' && $id) {
    $pdo->prepare('DELETE FROM data_pelanggan WHERE id=?')->execute([$id]);
    header('Location: pelanggan.php'); exit;
}

/* Ambil data pelanggan */
$pelanggans = $pdo->query('SELECT * FROM data_pelanggan')->fetchAll();
?>

<h2>Data Pelanggan</h2>
<button class="no-print" onclick="document.getElementById('form').style.display='block'">Tambah</button>
<button class="print-btn" onclick="printPage()">Print</button>

<table>
<thead><tr><th>No</th><th>Nama</th><th>No NIK</th><th>Email</th><th>Nomor WA</th><th class="no-print">Aksi</th></tr></thead>
<tbody>
<?php foreach ($pelanggans as $i => $c): ?>
<tr>
  <td><?= $i + 1 ?></td>
  <td><?= htmlspecialchars($c['nama_pelanggan']) ?></td>
  <td><?= htmlspecialchars($c['no_nik']) ?></td>
  <td><?= htmlspecialchars($c['email']) ?></td>
  <td><?= htmlspecialchars($c['nomor_wa']) ?></td>
  <td class="no-print">
    <a href="?action=edit&id=<?= $c['id'] ?>" class="btn-edit">Edit</a>
    <a href="?action=delete&id=<?= $c['id'] ?>" class="btn-delete" onclick="return confirmDelete()">Hapus</a>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<?php
$edit = ['nama_pelanggan' => '', 'no_nik' => '', 'email' => '', 'nomor_wa' => ''];
if ($action === 'edit') {
  $stmt = $pdo->prepare('SELECT * FROM data_pelanggan WHERE id=?');
  $stmt->execute([$id]);
  $edit = $stmt->fetch();
}
?>

<div id="form" style="display: <?= ($action === 'edit') ? 'block' : 'none'; ?>; margin-top: 1em;">
  <h3><?= ($action === 'edit' ? 'Edit' : 'Tambah'); ?> Pelanggan</h3>
  
  <form method="post">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    <div style="margin-bottom: 10px;">
      <label for="nama_pelanggan">Nama</label><br>
      <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="<?= htmlspecialchars($edit['nama_pelanggan']) ?>" required>
    </div>

    <div style="margin-bottom: 10px;">
      <label for="no_nik">No NIK</label><br>
      <input type="text" id="no_nik" name="no_nik" value="<?= htmlspecialchars($edit['no_nik']) ?>" required>
    </div>

    <div style="margin-bottom: 10px;">
      <label for="email">Email</label><br>
      <input type="email" id="email" name="email" value="<?= htmlspecialchars($edit['email']) ?>">
    </div>

    <div style="margin-bottom: 10px;">
      <label for="nomor_wa">Nomor WA</label><br>
      <input type="text" id="nomor_wa" name="nomor_wa" value="<?= htmlspecialchars($edit['nomor_wa']) ?>">
    </div>

    <button type="submit">Simpan</button>
    <button type="button" onclick="document.getElementById('form').style.display='none'">Batal</button>
  </form>
</div>


<?php include 'footer.php'; ?>

<style>

  td.no-print {
  background: transparent;
}

/* Tombol Edit dan Delete — dirancang lembut */
.btn-edit,
.btn-delete {
  background: transparent;
  border: none;
  color: #3498db; /* biru serasi */
  font-weight: 600;
  padding: 6px 10px;
  border-radius: 5px;
  transition: background 0.2s ease;
}

.btn-edit:hover {
  background-color: rgba(52, 152, 219, 0.15);
}

.btn-delete {
  color: #e74c3c;
}
.btn-delete:hover {
  background-color: rgba(231, 76, 60, 0.15);
}

  /* 🌈 Reset dan Umum */
* {
  box-sizing: border-box;
}
body {
  font-family: 'Segoe UI', Tahoma, sans-serif;
  background-color: #f9f9f9;
  color: #2c3e50;
  margin: 0;
  padding: 20px;
}

/* 📋 Tabel Pelanggan */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
  background: #fff;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  border-radius: 6px;
  overflow: hidden;
}

th, td {
  padding: 12px 16px;
  border-bottom: 1px solid #e0e0e0;
  font-size: 14px;
}

thead tr {
  background-color: #34495e;
  color: white;
  text-align: left;
}

tr:nth-child(even) {
  background-color: #f2f6f8;
}

tr:hover {
  background-color: #eaf1f6;
}

/* 🧩 Tombol Aksi */
.btn-edit, .btn-delete, button {
  padding: 8px 14px;
  border-radius: 5px;
  font-weight: 600;
  font-size: 14px;
  text-decoration: none;
  border: none;
  cursor: pointer;
  transition: background-color 0.25s, color 0.25s;
  margin-right: 6px;
}

/* 💙 Edit */
.btn-edit {
  background-color: #3498db;
  color: #fff;
}
.btn-edit:hover {
  background-color: #2980b9;
}

/* ❤️ Hapus */
.btn-delete {
  background-color: #e74c3c;
  color: #fff;
}
.btn-delete:hover {
  background-color: #c0392b;
}

/* ✨ Tombol Tambah dan Print */
.no-print,
.print-btn {
  margin: 8px 6px 20px 0;
  font-size: 14px;
  font-weight: 600;
}

.no-print {
  background-color: #34495e;
  color: white;
  border: 1px solid #34495e;
}
.no-print:hover {
  background-color: #34495e;
}

.print-btn {
  background-color: #9b59b6;
  color: white;
  border: 1px solid #8e44ad;
}
.print-btn:hover {
  background-color: #8e44ad;
}

/* 📥 Form Input */
form input[type="text"],
form input[type="email"] {
  width: 100%;
  padding: 10px 12px;
  margin-top: 5px;
  font-size: 15px;
  border: 1px solid #ccc;
  border-radius: 6px;
  transition: border-color 0.3s ease;
}

form input:focus {
  border-color: #3498db;
  outline: none;
}

form label {
  font-weight: 500;
}

/* 🧾 Form Kontainer */
#form {
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  margin-top: 20px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.06);
  max-width: 500px;
}

/* 🖨️ Print Safe */
@media print {
  .no-print,
  .print-btn {
    display: none !important;
  }
}

</style>

</script>
