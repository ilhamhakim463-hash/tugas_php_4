<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Mahasantri</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff0000 0%, #000000 100%);
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
        }
        h2 {
            text-align: center;
            color: #4a4a4a;
            margin-bottom: 20px;
        }
        form {
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"], textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        input[type="radio"], input[type="checkbox"] {
            margin-right: 10px;
        }
        .radio-group, .checkbox-group {
            margin-bottom: 15px;
        }
        .radio-group label, .checkbox-group label {
            display: inline;
            font-weight: normal;
            margin-right: 20px;
        }
        button {
            background: rgb(102, 126, 234);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        button:hover {
            background: #5a6fd8;
        }
        .result {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .result h3 {
            color: #4a4a4a;
            margin-bottom: 15px;
        }
        .result p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Pendaftaran Mahasantri</h2>

        <?php
        if (isset($_GET['nama'])) {
            // Display submitted data
            $nama = htmlspecialchars($_GET['nama']);
            $nim = htmlspecialchars($_GET['nim']);
            $jenis_kelamin = htmlspecialchars($_GET['jenis_kelamin']);
            $program_studi = htmlspecialchars($_GET['program_studi']);
            $hobi = isset($_GET['hobi']) ? $_GET['hobi'] : [];
            $alamat = htmlspecialchars($_GET['alamat']);

            echo "<div class='result'>";
            echo "<h3>Data Pendaftaran</h3>";
            echo "<p><strong>Nama Lengkap:</strong> $nama</p>";
            echo "<p><strong>NIM:</strong> $nim</p>";
            echo "<p><strong>Jenis Kelamin:</strong> $jenis_kelamin</p>";
            echo "<p><strong>Program Studi:</strong> $program_studi</p>";
            echo "<p><strong>Hobi:</strong> " . (empty($hobi) ? 'Tidak ada' : implode(', ', array_map('htmlspecialchars', $hobi))) . "</p>";
            echo "<p><strong>Alamat:</strong> $alamat</p>";
            echo "</div>";
        } else {
            // Display the form
        ?>
        <form action="" method="get">
            <label for="nama">Nama Lengkap:</label>
            <input type="text" id="nama" name="nama" required>

            <label for="nim">NIM:</label>
            <input type="text" id="nim" name="nim" required>

            <div class="radio-group">
                <label>Jenis Kelamin:</label><br>
                <input type="radio" id="laki" name="jenis_kelamin" value="Laki-laki" required>
                <label for="laki">Laki-laki</label>
                <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan">
                <label for="perempuan">Perempuan</label>
            </div>

            <label for="program_studi">Program Studi:</label>
            <select id="program_studi" name="program_studi" required>
                <option value="">- Pilih Program Studi -</option>
                <option value="PPL">PPL</option>
                <option value="DM">DM</option>
            </select>

            <div class="checkbox-group">
                <label>Hobi:</label><br>
                <input type="checkbox" id="ngoding" name="hobi[]" value="Ngoding">
                <label for="ngoding">Ngoding</label>
                <input type="checkbox" id="desain" name="hobi[]" value="Desain">
                <label for="desain">Desain</label>
                <input type="checkbox" id="membaca" name="hobi[]" value="Membaca">
                <label for="membaca">Membaca</label>
            </div>

            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" rows="4" required></textarea>

            <button type="submit">Daftar</button>
        </form>
        <?php
        }
        ?>
    </div>
</body>
</html>
