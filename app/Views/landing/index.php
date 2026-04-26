<!DOCTYPE html>
<html>
<head>
    <title>Cek Kelulusan</title>
</head>

<body>

<h2>Pengumuman Kelulusan</h2>

<!-- COUNTDOWN -->
<div id="countdown" style="font-size:30px; font-weight:bold;"></div>

<!-- FORM (AWALNYA DISSEMBUNYIKAN) -->
<div id="form-section" style="display:none;">
    
    <h3>Cek Kelulusan</h3>

    <form method="post" action="/cek">
        <input type="text" name="nisn" placeholder="NISN" required>
        <br><br>

        <input type="date" name="tanggal_lahir" required>
        <br><br>

        <button type="submit">Cek</button>
    </form>

</div>

<script>
    // target waktu dari PHP
    let targetTime = new Date("<?= $target_time ?>").getTime();

    let x = setInterval(function () {

        let now = new Date().getTime();
        let distance = targetTime - now;

        let days = Math.floor(distance / (1000 * 60 * 60 * 24));
        let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        let seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("countdown").innerHTML =
            days + "d " + hours + "h " + minutes + "m " + seconds + "s ";

        // kalau sudah habis
        if (distance < 0) {
            clearInterval(x);
            document.getElementById("countdown").innerHTML = "waktu pengumuman";

            // tampilkan form
            document.getElementById("form-section").style.display = "block";
        }

    }, 1000);
</script>

</body>
</html>