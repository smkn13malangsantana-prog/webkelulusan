<!DOCTYPE html>
<html>
<head>
    <title>Hasil</title>
</head>
<body>

<?php if(isset($siswa)): ?>

    <h2>Hasil Kelulusan</h2>
    <p>Nama: <?= $siswa['nama'] ?></p>
    <p>Status: <?= $siswa['status'] ?></p>

<?php else: ?>

    <p>Data tidak ditemukan</p>

<?php endif; ?>

</body>
</html>