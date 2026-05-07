<?php
include 'config.php';

/* =========================
   SIMPAN DATA BARU
========================= */
if(isset($_POST['simpan'])){
$conn->query("INSERT INTO pasien(nama_pasien,tanggal_lahir,jenis_kelamin,no_hp,alamat)
VALUES('$_POST[nama]','$_POST[tgl]','$_POST[jk]','$_POST[hp]','$_POST[alamat]')");
}

/* =========================
   HAPUS DATA
========================= */
if(isset($_GET['hapus'])){
$conn->query("DELETE FROM pasien WHERE id=$_GET[hapus]");
}

/* =========================
   AMBIL DATA EDIT
========================= */
$edit = null;

if(isset($_GET['edit'])){
$id_edit = $_GET['edit'];

$q_edit = $conn->query("SELECT * FROM pasien WHERE id='$id_edit'");
$edit = $q_edit->fetch_assoc();
}

/* =========================
   UPDATE DATA
========================= */
if(isset($_POST['update'])){

$id = $_POST['id'];

$conn->query("UPDATE pasien SET
nama_pasien='$_POST[nama]',
tanggal_lahir='$_POST[tgl]',
jenis_kelamin='$_POST[jk]',
no_hp='$_POST[hp]',
alamat='$_POST[alamat]'
WHERE id='$id'");

echo "<script>
alert('Data berhasil diupdate');
window.location='pasien.php';
</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Pasien</h2>

<!-- =========================
     FORM INPUT / EDIT
========================= -->

<form method="POST" class="card p-3 mb-3">

<input type="hidden" name="id"
value="<?= $edit ? $edit['id'] : '' ?>">

<input type="text"
name="nama"
class="form-control mb-2"
placeholder="Nama Pasien"
value="<?= $edit ? $edit['nama_pasien'] : '' ?>">

<input type="date"
name="tgl"
class="form-control mb-2"
value="<?= $edit ? $edit['tanggal_lahir'] : '' ?>">

<select name="jk" class="form-control mb-2">

<option value="Laki-laki"
<?= ($edit && $edit['jenis_kelamin']=='Laki-laki') ? 'selected' : '' ?>>
Laki-laki
</option>

<option value="Perempuan"
<?= ($edit && $edit['jenis_kelamin']=='Perempuan') ? 'selected' : '' ?>>
Perempuan
</option>

</select>

<input type="text"
name="hp"
class="form-control mb-2"
placeholder="No HP"
value="<?= $edit ? $edit['no_hp'] : '' ?>">

<textarea
name="alamat"
class="form-control mb-2"
placeholder="Alamat"><?= $edit ? $edit['alamat'] : '' ?></textarea>

<?php if($edit){ ?>

<button class="btn btn-warning" name="update">
Update
</button>

<a href="pasien.php" class="btn btn-secondary mt-2">
Batal
</a>

<?php } else { ?>

<button class="btn btn-primary" name="simpan">
Simpan
</button>

<?php } ?>

</form>

<!-- =========================
     TABEL DATA
========================= -->

<table class="table table-bordered">

<tr>
<th>Nama</th>
<th>JK</th>
<th>No HP</th>
<th>Aksi</th>
</tr>

<?php
$q=$conn->query("SELECT * FROM pasien");

while($d=$q->fetch_assoc()){
?>

<tr>

<td><?= $d['nama_pasien'] ?></td>
<td><?= $d['jenis_kelamin'] ?></td>
<td><?= $d['no_hp'] ?></td>

<td>

<a href="?edit=<?= $d['id'] ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="?hapus=<?= $d['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

<a href="index.php" class="btn btn-secondary">
Kembali
</a>

</div>

</body>
</html>