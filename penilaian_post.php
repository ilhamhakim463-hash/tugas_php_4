<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penilaian Mahasantri</title>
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
        input[type="text"], input[type="password"], input[type="number"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            background: #f5576c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        button:hover {
            background: #e74c3c;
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
        <h2>Form Penilaian Mahasantri</h2>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Process the form
            $username = htmlspecialchars($_POST['username']);
            $password = htmlspecialchars($_POST['password']); // Note: In real app, hash password
            $mata_kuliah = htmlspecialchars($_POST['mata_kuliah']);
            $nilai = (int)$_POST['nilai'];

            // Determine grade and status
            if ($nilai >= 80) {
                $grade = 'A';
                $status = 'Lulus';
            } elseif ($nilai >= 70) {
                $grade = 'B';
                $status = 'Tidak Lulus';
            } elseif ($nilai >= 60) {
                $grade = 'C';
                $status = 'Tidak Lulus';
            } elseif ($nilai >= 50) {
                $grade = 'D';
                $status = 'Tidak Lulus';
            } else {
                $grade = 'E';
                $status = 'Tidak Lulus';
            }

            echo "<div class='result'>";
            echo "<h3>Hasil Penilaian</h3>";
            echo "<p><strong>Username:</strong> $username</p>";
            echo "<p><strong>Password:</strong> [Disembunyikan]</p>";
            echo "<p><strong>Mata Kuliah:</strong> $mata_kuliah</p>";
            echo "<p><strong>Nilai:</strong> $nilai</p>";
            echo "<p><strong>Grade:</strong> $grade</p>";
            echo "<p><strong>Status:</strong> $status</p>";
            echo "</div>";
        } else {
            // Display the form
        ?>
        <form action="" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="mata_kuliah">Mata Kuliah:</label>
            <select id="mata_kuliah" name="mata_kuliah" required>
                <option value="">- Pilih Mata Kuliah -</option>
                <option value="Web Design">Web Design</option>
                <option value="PHP">PHP</option>
                <option value="Web Programming">Web Programming</option>
            </select>

            <label for="nilai">Nilai:</label>
            <input type="number" id="nilai" name="nilai" min="0" max="100" required>

            <button type="submit">Proses</button>
        </form>
        <?php
        }
        ?>
    </div>
</body>
</html>
