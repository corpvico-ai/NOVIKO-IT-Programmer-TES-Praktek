<?php
include 'config.php';

/* =========================
   SIMPAN DATA
========================= */
if(isset($_POST['simpan'])){
$conn->query("INSERT INTO kunjungan(id_pasien,tanggal_kunjungan,poli,dokter,pembayaran,status)
VALUES('$_POST[pasien]','$_POST[tanggal]','$_POST[poli]','$_POST[dokter]','$_POST[bayar]','Terdaftar')");
}

/* =========================
   BATAL KUNJUNGAN
========================= */
if(isset($_GET['batal'])){
$conn->query("UPDATE kunjungan SET status='Batal' WHERE id=$_GET[batal]");
}

/* =========================
   AMBIL DATA EDIT
========================= */
$edit = null;

if(isset($_GET['edit'])){

$id_edit = $_GET['edit'];

$q_edit = $conn->query("SELECT * FROM kunjungan WHERE id='$id_edit'");

$edit = $q_edit->fetch_assoc();
}

/* =========================
   UPDATE DATA
========================= */
if(isset($_POST['update'])){

$id = $_POST['id'];

$conn->query("UPDATE kunjungan SET
id_pasien='$_POST[pasien]',
tanggal_kunjungan='$_POST[tanggal]',
poli='$_POST[poli]',
dokter='$_POST[dokter]',
pembayaran='$_POST[bayar]'
WHERE id='$id'");

echo "
<script>
alert('Data berhasil diupdate');
window.location='kunjungan.php';
</script>
";
}
?>

<!DOCTYPE html>
<html>

<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Kunjungan</h2>

<!-- =========================
     FORM INPUT / EDIT
========================= -->

<form method="POST" class="card p-3 mb-3">

<input type="hidden"
name="id"
value="<?= $edit ? $edit['id'] : '' ?>">

<select name="pasien" class="form-control mb-2">

<?php
$p=$conn->query("SELECT * FROM pasien");

while($d=$p->fetch_assoc()){

$selected = '';

if($edit && $edit['id_pasien']==$d['id']){
$selected = 'selected';
}

echo "
<option value='$d[id]' $selected>
$d[nama_pasien]
</option>
";
}
?>

</select>

<input type="date"
name="tanggal"
class="form-control mb-2"
value="<?= $edit ? $edit['tanggal_kunjungan'] : '' ?>">

<input type="text"
name="poli"
class="form-control mb-2"
placeholder="Poli"
value="<?= $edit ? $edit['poli'] : '' ?>">

<input type="text"
name="dokter"
class="form-control mb-2"
placeholder="Dokter"
value="<?= $edit ? $edit['dokter'] : '' ?>">

<input type="text"
name="bayar"
class="form-control mb-2"
placeholder="Pembayaran"
value="<?= $edit ? $edit['pembayaran'] : '' ?>">

<?php if($edit){ ?>

<button class="btn btn-warning" name="update">
Update
</button>

<a href="kunjungan.php"
class="btn btn-secondary mt-2">
Batal Edit
</a>

<?php } else { ?>

<button class="btn btn-success" name="simpan">
Simpan
</button>

<?php } ?>

</form>

<!-- =========================
     TABEL DATA
========================= -->

<table class="table table-bordered">

<tr>
<th>Pasien</th>
<th>Tanggal</th>
<th>Poli</th>
<th>Dokter</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php
$q=$conn->query("
SELECT k.*,p.nama_pasien
FROM kunjungan k
JOIN pasien p ON k.id_pasien=p.id
");

while($d=$q->fetch_assoc()){
?>

<tr>

<td><?= $d['nama_pasien'] ?></td>
<td><?= $d['tanggal_kunjungan'] ?></td>
<td><?= $d['poli'] ?></td>
<td><?= $d['dokter'] ?></td>
<td><?= $d['status'] ?></td>

<td>

<a href="?edit=<?= $d['id'] ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="?batal=<?= $d['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Batalkan kunjungan?')">
Batal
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