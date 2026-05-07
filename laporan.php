
<?php include 'config.php';

$where = " WHERE 1=1 ";

if(!empty($_GET['nama'])){
$where .= " AND p.nama_pasien LIKE '%".$_GET['nama']."%'";
}

if(!empty($_GET['tanggal'])){
$where .= " AND k.tanggal_kunjungan='".$_GET['tanggal']."'";
}

if(!empty($_GET['dokter'])){
$where .= " AND k.dokter LIKE '%".$_GET['dokter']."%'";
}

if(!empty($_GET['diagnosa'])){
$where .= " AND a.diagnosa LIKE '%".$_GET['diagnosa']."%'";
}

if(!empty($_GET['status'])){
$where .= " AND k.status='".$_GET['status']."'";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Laporan Kunjungan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h2>Laporan Kunjungan</h2>

<form method="GET" class="card p-3 mb-4">
<div class="row">
<div class="col-md-3">
<input type="text" name="nama" class="form-control" placeholder="Nama Pasien">
</div>

<div class="col-md-2">
<input type="date" name="tanggal" class="form-control">
</div>

<div class="col-md-2">
<input type="text" name="dokter" class="form-control" placeholder="Dokter">
</div>

<div class="col-md-2">
<input type="text" name="diagnosa" class="form-control" placeholder="Diagnosa">
</div>

<div class="col-md-2">
<select name="status" class="form-control">
<option value="">Semua Status</option>
<option>Terdaftar</option>
<option>Sudah Asesmen</option>
<option>Batal</option>
</select>
</div>

<div class="col-md-1">
<button class="btn btn-primary">Filter</button>
</div>
</div>
</form>

<table class="table table-bordered">
<tr>
<th>Tanggal</th>
<th>Nama Pasien</th>
<th>Poli</th>
<th>Dokter</th>
<th>Diagnosis Awal</th>
<th>Status</th>
</tr>

<?php
$q = $conn->query("SELECT k.*, p.nama_pasien, a.diagnosa
FROM kunjungan k
JOIN pasien p ON k.id_pasien=p.id
LEFT JOIN asesmen a ON a.id_kunjungan=k.id
$where
ORDER BY k.tanggal_kunjungan DESC");

while($d = $q->fetch_assoc()){
?>
<tr>
<td><?= $d['tanggal_kunjungan'] ?></td>
<td><?= $d['nama_pasien'] ?></td>
<td><?= $d['poli'] ?></td>
<td><?= $d['dokter'] ?></td>
<td><?= $d['diagnosa'] ?></td>
<td><?= $d['status'] ?></td>
</tr>
<?php } ?>
</table>

<a href="index.php" class="btn btn-secondary">Kembali</a>

<button onclick="window.print()" class="btn btn-success">Print</button>

</div>
</body>



</html>
