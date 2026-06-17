<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penginputan Nilai</title>
    <style>
        body {
            background-color: #f0e68c; /* Warna kuning persis seperti gambar */
            font-family: "Times New Roman", Times, serif; /* Font sesuai contoh */
            padding: 20px;
            margin: 0;
        }
        .container {
                       background-color: #f0e68c;
            padding: 20px;
            width: 100%;
        }
        .hasil {
            background-color: #008000; /* Hijau tua persis gambar */
            color: #ffffff; /* Tulisan putih */
            font-family: "Times New Roman", Times, serif;
            font-size: 24px;
            font-weight: bold;
            padding: 12px;
            text-align: center;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
            width: 200px;
        }
        label {
            font-family: "Times New Roman", Times, serif;
            font-size: 16px;
            color: #000000;
        }
        input[type="number"] {
            font-family: "Times New Roman", Times, serif;
            font-size: 14px;
            padding: 3px;
            width: 60px;
        }
        button {
            font-family: "Times New Roman", Times, serif;
            font-size: 14px;
            padding: 3px 8px;
            cursor: pointer;
        }
        /* Warna untuk nilai lain sesuai aturan */
        .nilai-a { background-color: #008000; }
        .nilai-b { background-color: #18a518; }
        .nilai-c { background-color: #FF8C00; }
        .nilai-d { background-color: #FF4500; }
        .nilai-e { background-color: #B22222; }
    </style>
</head>
<body>
    <div class="container">
        <?php
        if (isset($_POST['nilai'])) {
            $nilai = (int)$_POST['nilai'];

            if ($nilai >= 81 && $nilai <= 100) {
                $teks = "Mendapatkan Nilai A";
                $kelas = "nilai-a";
            } elseif ($nilai >= 70 && $nilai <= 80) {
                $teks = "Mendapatkan Nilai B";
                $kelas = "nilai-b";
            } elseif ($nilai >= 60 && $nilai < 70) {
                $teks = "Mendapatkan Nilai C";
                $kelas = "nilai-c";
            } elseif ($nilai >= 50 && $nilai < 60) {
                $teks = "Mendapatkan Nilai D";
                $kelas = "nilai-d";
            } elseif ($nilai >= 0 && $nilai < 50) {
                $teks = "Mendapatkan Nilai E";
                $kelas = "nilai-e";
            } else {
                $teks = "Nilai Tidak Valid!";
                $kelas = "nilai-e";
            }

            echo "<div class='hasil $kelas'>$teks</div>";
        }
        ?>

        <form method="post" action="">
            <label>Inputkan Nilai</label><br><br>
            <input type="number" name="nilai" min="0" max="100" required>
            <button type="submit">Nilai</button>
        </form>
    </div>
</body>
</html>