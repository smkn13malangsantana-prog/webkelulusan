<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h3>Tambah Siswa</h3>

<form method="post" action="/adm/siswa/simpan">

    <input type="text" name="nisn" placeholder="NISN"><br><br>
    <input type="text" name="nama" placeholder="Nama"><br><br>
    <input type="text" name="tempat_lahir" placeholder="Tempat Lahir"><br><br>

    <input type="date" name="tanggal_lahir"><br><br>

    <input type="text" name="kelas" placeholder="Kelas"><br><br>
    <input type="text" name="kompetensi_keahlian" placeholder="Kompetensi Keahlian"><br><br>
    <input type="text" name="sekolah" placeholder="Sekolah"><br><br>

    <input type="text" name="status" placeholder="Status"><br><br>

    <button type="submit">Simpan</button>

</form>

<?= $this->endSection() ?>