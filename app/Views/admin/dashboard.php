<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h3>Dashboard</h3>

<p>Total siswa: <?= $total ?></p>
<p>Sudah cek: <?= $sudah ?></p>
<p>Belum cek: <?= $belum ?></p>

<hr>

<h4>Daftar Siswa</h4>

<table border="1" cellpadding="5">
    <tr>
        <th>Nama</th>
        <th>NISN</th>
        <th>Status</th>
        <th>Sudah Cek</th>
    </tr>

    <?php foreach($siswa as $s): ?>
    <tr>
        <td><?= $s['nama'] ?></td>
        <td><?= $s['nisn'] ?></td>
        <td><?= $s['status'] ?></td>
        <td><?= $s['sudah_cek'] ? 'YA' : 'TIDAK' ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<?= $this->endSection() ?>