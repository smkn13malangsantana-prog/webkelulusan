<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
</head>
<body>

<h2>ADMIN PANEL</h2>

<nav>
    <a href="/adm/dashboard">Dashboard</a> |
    <a href="/adm/siswa">Siswa</a> |
    <a href="/adm/sekolah">Sekolah</a> |
    <a href="/adm/countdown">Countdown</a> |
    <a href="/adm/logout">Logout</a>
</nav>

<hr>

<?= $this->renderSection('content') ?>

</body>
</html>