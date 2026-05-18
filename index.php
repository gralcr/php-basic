<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Basic</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>Belajar PHP Dasar</h1>

        <?php
            $nama = "Gregorius Alvaro";
            $umur = 17;

            echo "<p>Halo, nama saya <b>$nama</b></p>";
            echo "<p>Umur saya <b>$umur tahun</b></p>";

            if($umur >= 18){
                echo "<p>Status: Dewasa</p>";
            } else {
                echo "<p>Status: Remaja</p>";
            }

            // Perulangan
            echo "<h3>Daftar Angka:</h3>";

            for($i = 1; $i <= 5; $i++){
                echo "Angka ke-$i <br>";
            }
        ?>

        <hr>

        <h2>Form Input</h2>

        <form method="POST">
            <input type="text" name="nama_user" placeholder="Masukkan nama">
            <button type="submit">Kirim</button>
        </form>

        <?php
            if(isset($_POST['nama_user'])){
                $user = $_POST['nama_user'];

                echo "<p>Halo, $user 👋</p>";
            }
        ?>

    </div>

</body>
</html>