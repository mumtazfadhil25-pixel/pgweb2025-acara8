<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kecamatan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Creepster&family=Metal+Mania&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #1a0000;
            background-image: url('https://www.transparenttextures.com/patterns/cracks.png');
            font-family: 'Metal Mania', cursive;
            color: #ff4500;
            text-shadow: 0 0 5px #ff0000, 0 0 10px #ff0000;
            padding: 20px;
        }

        h1 {
            font-family: 'Creepster', cursive;
            font-size: 4em;
            text-align: center;
            color: #ff6347;
            margin-bottom: 30px;
            text-shadow: 0 0 10px #ff0000, 0 0 15px #ff0000, 0 0 20px #ff0000;
        }

        .container {
            background: rgba(10, 0, 0, 0.8);
            padding: 40px;
            border-radius: 10px;
            border: 2px solid #ff4500;
            box-shadow: 0 0 20px #ff0000, 0 0 30px #ff0000 inset;
            margin: auto;
            width: 80%;
        }

        .input-link {
            display: inline-block;
            margin-bottom: 30px;
            padding: 15px 25px;
            background-color: #ff4500;
            border: none;
            border-radius: 5px;
            color: #1a0000;
            font-family: 'Creepster', cursive;
            font-size: 1.8em;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            text-shadow: 0 0 5px #000;
        }

        .input-link:hover {
            background-color: #ff6347;
            color: #000;
            box-shadow: 0 0 20px #ff4500;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 0 15px #ff0000;
        }

        th, td {
            border: 1px solid #ff4500;
            padding: 12px;
            text-align: center;
            color: #ffdead;
            font-size: 1.1em;
        }

        th {
            background-color: #660000;
            font-family: 'Creepster', cursive;
            font-size: 1.5em;
            color: #ffc107;
            text-shadow: 0 0 5px #ff0000;
        }

        tr:nth-child(even) {
            background-color: #330000;
        }

        tr:hover {
            background-color: #4d0000;
        }

        .no-data {
            text-align: center;
            font-size: 1.5em;
            color: #ff6347;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tabel Data Kecamatan</h1>
        <a href='input/index.html' class='input-link'>Input Data Baru</a><br><br>
        <?php
            // Koneksi ke database
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "pgwebacara8";

            $conn = new mysqli($servername, $username, $password, $dbname);

            // Cek koneksi
            if ($conn->connect_error) {
                die("<p class='no-data'>Koneksi ke neraka gagal: " . $conn->connect_error . "</p>");
            }

            // Query ambil data
            $sql = "SELECT id, kecamatan, luas, jumlah_penduduk, longitude, latitude FROM data_kecamatan";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr>
                        <th>ID</th>
                        <th>Nama Kecamatan</th>
                        <th>Luas (km\u00b2)</th>
                        <th>Jumlah Penduduk</th>
                        <th>Longitude</th>
                        <th>Latitude</th>
                      </tr>";

                // Tampilkan setiap baris data
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['kecamatan']}</td>
                            <td>{$row['luas']}</td>
                            <td>{$row['jumlah_penduduk']}</td>
                            <td>{$row['longitude']}</td>
                            <td>{$row['latitude']}</td>
                          </tr>";
                }

                echo "</table>";
            } else {
                echo "<p class='no-data'>Tidak ada data terkutuk yang ditemukan.</p>";
            }

            $conn->close();
        ?>
    </div>
</body>
</html>
