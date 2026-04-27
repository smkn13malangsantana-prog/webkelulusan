<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h3>Edit Siswa</h3>

<form method="post" action="/adm/siswa/update/<?= $siswa['id'] ?>">

    <input type="text" name="nisn" value="<?= $siswa['nisn'] ?>"><br><br>
    <input type="text" name="nama" value="<?= $siswa['nama'] ?>"><br><br>
    <input type="text" name="tempat_lahir" value="<?= $siswa['tempat_lahir'] ?>"><br><br>

    <input type="date" name="tanggal_lahir" value="<?= $siswa['tanggal_lahir'] ?>"><br><br>

    <input type="text" name="kelas" value="<?= $siswa['kelas'] ?>"><br><br>
    <input type="text" name="kompetensi_keahlian" value="<?= $siswa['kompetensi_keahlian'] ?>"><br><br>
    <input type="text" name="sekolah" value="<?= $siswa['sekolah'] ?>"><br><br>

    <input type="text" name="status" value="<?= $siswa['status'] ?>"><br><br>

    <button type="submit">Update</button>

    <a href="/adm/siswa">
        <button type="button">Cancel</button>
    </a>

</form>

<?= $this->endSection() ?>