<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h3>Data Siswa</h3>

<div style="margin-bottom:15px;">

    <a href="/adm/siswa/tambah">
        <button>+ Tambah Siswa</button>
    </a>

    <a href="/adm/siswa/template">
        <button>Download Template</button>
    </a>

</div>
<h5>Pastikan sebelum import format tanggal YYYY-MM-DD</h5>
<br>
<form action="/adm/siswa/import-excel" method="post" enctype="multipart/form-data">
    <input type="file" name="file" accept=".xlsx">
    <button type="submit">Import Excel</button>
</form>
<br>

<form method="get" action="/adm/siswa">
    <input type="text" name="q" placeholder="Cari nama / NISN" value="<?= $keyword ?? '' ?>">
    <button type="submit">Cari</button>
    <a href="/adm/siswa">Reset</a>
</form>
<?php if(!empty($keyword)): ?>
<p>Hasil pencarian: <b><?= $keyword ?></b></p>
<?php endif; ?>

<br>
<form method="post" action="/adm/siswa/hapus-multiple">
    <table border="1" cellpadding="5">
        <tr>
            <th><input type="checkbox" id="select-all"></th>
            <th>Nama</th>
            <th>NISN</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Kelas</th>
            <th>Komli</th>
            <th>Sekolah</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php foreach($siswa as $s): ?>
        <tr>
            <td>
                <input type="checkbox" name="ids[]" value="<?= $s['id'] ?>">
            </td>
            <td><?= $s['nama'] ?></td>
            <td><?= $s['nisn'] ?></td>
            <td><?= $s['tempat_lahir'] ?></td>
            <td><?= $s['tanggal_lahir'] ?></td>
            <td><?= $s['kelas'] ?></td>
            <td><?= $s['kompetensi_keahlian'] ?></td>
            <td><?= $s['sekolah'] ?></td>
            <td><?= $s['status'] ?></td>
            <td>
                <a href="/adm/siswa/edit/<?= $s['id'] ?>">Edit</a> |
                <a href="/adm/siswa/hapus/<?= $s['id'] ?>">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <button type="submit" onclick="return confirm('Hapus data terpilih?')">
    Hapus Terpilih
    </button>

    <br><br>
</form>

<script>
document.getElementById('select-all').addEventListener('click', function() {
    let checkboxes = document.querySelectorAll('input[name="ids[]"]');
    for (let checkbox of checkboxes) {
        checkbox.checked = this.checked;
    }
});
</script>

<?= $this->endSection() ?>