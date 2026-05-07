<?php
include 'config.php';

/* =========================
   HAPUS DATA
========================= */

if(isset($_GET['hapus'])){

$id_hapus = $_GET['hapus'];

$conn->query("
DELETE FROM asesmen
WHERE id='$id_hapus'
");

echo "
<script>
alert('Data berhasil dihapus');
window.location='asesmen.php';
</script>
";
}

/* =========================
   SIMPAN DATA
========================= */
if(isset($_POST['simpan'])){

$conn->query("INSERT INTO asesmen(
id_kunjungan,
keluhan,
tekanan_darah,
suhu,
berat_badan,
diagnosa,
terapi,
catatan
)

VALUES(
'$_POST[kunjungan]',
'$_POST[keluhan]',
'$_POST[td]',
'$_POST[suhu]',
'$_POST[bb]',
'$_POST[diagnosa]',
'$_POST[terapi]',
'$_POST[catatan]'
)");

$conn->query("
UPDATE kunjungan
SET status='Sudah Asesmen'
WHERE id='$_POST[kunjungan]'
");
}

/* =========================
   AMBIL DATA EDIT
========================= */

$edit = null;

if(isset($_GET['edit'])){

$id_edit = $_GET['edit'];

$q_edit = $conn->query("
SELECT * FROM asesmen
WHERE id='$id_edit'
");

$edit = $q_edit->fetch_assoc();
}

/* =========================
   UPDATE DATA
========================= */

if(isset($_POST['update'])){

$id = $_POST['id'];

$conn->query("
UPDATE asesmen SET

id_kunjungan='$_POST[kunjungan]',
keluhan='$_POST[keluhan]',
tekanan_darah='$_POST[td]',
suhu='$_POST[suhu]',
berat_badan='$_POST[bb]',
diagnosa='$_POST[diagnosa]',
terapi='$_POST[terapi]',
catatan='$_POST[catatan]'

WHERE id='$id'
");

echo "
<script>
alert('Asesmen berhasil diupdate');
window.location='asesmen.php';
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

<h2>Asesmen</h2>

<!-- =========================
     FORM INPUT / EDIT
========================= -->

<form method="POST" class="card p-3 mb-3">

<input type="hidden"
name="id"
value="<?= $edit ? $edit['id'] : '' ?>">

<select name="kunjungan" class="form-control mb-2">

<?php
$q=$conn->query("
SELECT k.id,p.nama_pasien
FROM kunjungan k
JOIN pasien p ON k.id_pasien=p.id
");

while($d=$q->fetch_assoc()){

$selected = '';

if($edit && $edit['id_kunjungan']==$d['id']){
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

<textarea
name="keluhan"
class="form-control mb-2"
placeholder="Keluhan"><?= $edit ? $edit['keluhan'] : '' ?></textarea>

<input type="text"
name="td"
class="form-control mb-2"
placeholder="Tekanan Darah"
value="<?= $edit ? $edit['tekanan_darah'] : '' ?>">

<input type="text"
name="suhu"
class="form-control mb-2"
placeholder="Suhu"
value="<?= $edit ? $edit['suhu'] : '' ?>">

<input type="text"
name="bb"
class="form-control mb-2"
placeholder="Berat Badan"
value="<?= $edit ? $edit['berat_badan'] : '' ?>">

<input type="text"
name="diagnosa"
class="form-control mb-2"
placeholder="Diagnosis"
value="<?= $edit ? $edit['diagnosa'] : '' ?>">

<textarea
name="terapi"
class="form-control mb-2"
placeholder="Terapi"><?= $edit ? $edit['terapi'] : '' ?></textarea>

<textarea
name="catatan"
class="form-control mb-2"
placeholder="Catatan"><?= $edit ? $edit['catatan'] : '' ?></textarea>

<?php if($edit){ ?>

<button class="btn btn-warning" name="update">
Update
</button>

<a href="asesmen.php"
class="btn btn-secondary mt-2">
Batal Edit
</a>

<?php } else { ?>

<button class="btn btn-warning" name="simpan">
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
<th>Keluhan</th>
<th>Diagnosis</th>
<th>Tekanan Darah</th>
<th>Aksi</th>
</tr>

<?php
$data = $conn->query("
SELECT a.*, p.nama_pasien
FROM asesmen a
JOIN kunjungan k ON a.id_kunjungan=k.id
JOIN pasien p ON k.id_pasien=p.id
");

while($d=$data->fetch_assoc()){
?>

<tr>

<td><?= $d['nama_pasien'] ?></td>
<td><?= $d['keluhan'] ?></td>
<td><?= $d['diagnosa'] ?></td>
<td><?= $d['tekanan_darah'] ?></td>

<td>

<a href="?edit=<?= $d['id'] ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="?hapus=<?= $d['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data?')">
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